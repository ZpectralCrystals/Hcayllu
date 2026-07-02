package com.farmhouse.hcaylluapp.viewmodels

import android.app.Application
import android.content.Context
import android.content.Intent
import android.graphics.Bitmap
import android.graphics.BitmapFactory
import android.graphics.Color
import android.graphics.Paint
import android.graphics.pdf.PdfDocument
import android.os.Build
import android.os.Environment
import android.util.Log
import androidx.core.content.FileProvider
import androidx.lifecycle.AndroidViewModel
import androidx.lifecycle.viewModelScope
import androidx.navigation.NavController
import com.farmhouse.hcaylluapp.core.data.DataStoreManager
import com.farmhouse.hcaylluapp.core.data.DatabaseHelper
import com.farmhouse.hcaylluapp.core.navigation.LoginScreen
import com.farmhouse.hcaylluapp.core.navigation.MainScreen
import com.farmhouse.hcaylluapp.core.network.ApiService
import com.farmhouse.hcaylluapp.core.network.RetrofitHelper
import com.farmhouse.hcaylluapp.models.BaneoDetail
import com.farmhouse.hcaylluapp.models.EmpleadoDetail
import com.farmhouse.hcaylluapp.models.HorarioDetail
import com.farmhouse.hcaylluapp.models.MarcacionDetail
import com.farmhouse.hcaylluapp.models.MarcacionReportRow
import com.farmhouse.hcaylluapp.models.ProgramacionDetail
import com.farmhouse.hcaylluapp.models.ProgramacionTurnoDetail
import com.farmhouse.hcaylluapp.models.UserDetail
import com.google.gson.Gson
import id.zelory.compressor.Compressor
import id.zelory.compressor.constraint.quality
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.update
import kotlinx.coroutines.launch
import kotlinx.coroutines.withContext
import okhttp3.MediaType.Companion.toMediaTypeOrNull
import okhttp3.MultipartBody
import okhttp3.RequestBody.Companion.asRequestBody
import okhttp3.RequestBody.Companion.toRequestBody
import okhttp3.ResponseBody
import org.json.JSONObject
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response
import java.io.File
import java.io.FileOutputStream
import java.text.SimpleDateFormat
import java.util.Calendar
import java.util.Date
import java.util.Locale
import java.util.zip.ZipEntry
import java.util.zip.ZipOutputStream

class DataStoreViewModel(application: Application, private val repository: DataStoreManager) : AndroidViewModel(application) {

    private val context: Context get() = getApplication<Application>().applicationContext
    //UserDetail
    private val _userDetail = MutableStateFlow<UserDetail?>(null) // Inicia como null
    val userDetail: StateFlow<UserDetail?> = _userDetail
    //Loading data
    private val _isLoading = MutableStateFlow(true) // Estado de carga
    val isLoading: StateFlow<Boolean> = _isLoading

    //App status
    private val _appStatus = MutableStateFlow(false) // Estado de la app
    val appStatus: StateFlow<Boolean> = _appStatus

    //Database status
    private val _databaseStatus = MutableStateFlow(0) // Estado de base de datos (0:no cargada o incompatible, 1:no actualizada, 2:actualizada)
    val databaseStatus : StateFlow<Int> = _databaseStatus

    private var deviceName: String = Build.MODEL
    private val apiService = RetrofitHelper.api
    private val dbName = "hcaylludb.sqlite"

    //Inicializa
    init {
        viewModelScope.launch {
            repository.currentDataStoreFlow.collect { prefs ->
                _userDetail.value = prefs
                _isLoading.value = false // Indica que los datos han sido cargados
            }
        }
    }

    fun getAppVersion(): String {
        val packageInfo = context.packageManager.getPackageInfo(context.packageName, 0)
        val version = packageInfo.versionName ?: "-"
        return version
    }

    /**
     * GENERAL
     */

    //Operacion LOGIN
    fun login(email: String, password: String, onResult: (Boolean, String?) -> Unit) {
        //hacemos un request a api login
        val startedAt = System.currentTimeMillis()
        val request = ApiService.LoginRequest(email, password, deviceName)
        apiService.login(request).enqueue(object : Callback<UserDetail> {
            override fun onResponse(call: Call<UserDetail>, response: Response<UserDetail>) {
                Log.d("HCAylluPerf", "login response ${System.currentTimeMillis() - startedAt}ms code=${response.code()}")
                if (response.isSuccessful) {
                    response.body()?.let { user ->
                        //
                        if(user.appVersion != getAppVersion()) {
                            onResult(false, "DESCARGA LA NUEVA VERISÓN")
                            return
                        }
                        viewModelScope.launch(Dispatchers.IO) {
                            // La BD real puede ser pesada; borrarla en UI hace que el login parezca congelado.
                            val dbHelper = DatabaseHelper(context, dbName)
                            dbHelper.deleteDatabase()
                            withContext(Dispatchers.Main) {
                                //guardamos los datos del usuario logueado
                                saveUserDetail(user)
                                //retornamos ok
                                onResult(true, null)
                            }
                        }
                    } ?: onResult(false, "Error: Respuesta vacía del servidor")
                } else {
                    // Leer el mensaje de error del servidor
                    val errorMessage = parseError(response.errorBody())
                    onResult(false, errorMessage)
                    //onResult(false, "Error no success: ${response.message()} (${response.code()})")
                }
            }
            override fun onFailure(call: Call<UserDetail>, t: Throwable) {
                Log.d("HCAylluPerf", "login failure ${System.currentTimeMillis() - startedAt}ms")
                Log.d("Errord e conexión ", "Error de conexión: ${t.localizedMessage}")
                onResult(false, "Error de conexión: ${t.localizedMessage}")
            }
        })
    }

    //Guarda datos del usuario en el datastore
    fun saveUserDetail(user: UserDetail) {
        viewModelScope.launch {
            repository.saveToDataStore(user)
            _userDetail.value = user
            _isLoading.value = false
        }
    }

    //Remueve datos de usuario del datastore
    fun logout(navController: NavController) {
        viewModelScope.launch {
            repository.clearDataStore()
            _userDetail.value = null
            _isLoading.value = false
            navController.navigate(LoginScreen) {
                popUpTo(MainScreen) { inclusive = true } // Elimina "MainScreen" del backstack
            }
        }
    }

    fun checkApp() {
        val dbFile = context.getDatabasePath(dbName)
        val result = dbFile.exists()
        if(result) {
            try
            {
                val dbHelper = DatabaseHelper(context, dbName)
                val app = dbHelper.getApp()
                _appStatus.update { app == getAppVersion() }
            }
            catch (e: Exception)
            {
                _appStatus.update { true }//si no existe base de datos consideramos ok
            }
        } else {
            _appStatus.update { true }//si no existe base de datos consideramos ok
        }
    }

    //verificamos la base de datos (si existe y es del mismo tipo de servicio que el user)
    fun checkDatabase() {
        val dbFile = context.getDatabasePath(dbName)
        val result = dbFile.exists()
        //si existe la base de datos
        if(result) {
            try {
                val dbHelper = DatabaseHelper(context, dbName)
                val dbisok = dbHelper.getCheckServicio(_userDetail.value?.orgServicioId ?: 98)
                //si la base de datos el del mismo tipo de servicio que el user
                if(dbisok) {
                    //si existen datos para subir
                    val countMarcaciones = dbHelper.getMarcacionesCountToInsert()

                    if(countMarcaciones == 0) {
                        _databaseStatus.update { 2 }//db actualizada
                    } else {
                        _databaseStatus.update { 1 }//db requiere sincronizacion
                    }
                } else {
                    _databaseStatus.update { 0 }
                }
            } catch (e: Exception) {
                _databaseStatus.update { 0 }
            }
        } else {
            _databaseStatus.update { 0 }
        }
    }

    //verificar empleado existe
    fun checkEmpleado(codigo: String): Int {
        val dbHelper = DatabaseHelper(context, dbName)
        val empleado = dbHelper.checkEmpleado(codigo)
        return empleado
    }

    /**
     * OBTENER DATOS
     */

    //obtenemos el empleado
    fun getEmpleado(id: Int): EmpleadoDetail? {
        val dbHelper = DatabaseHelper(context, dbName)
        val empleado = dbHelper.getEmpleado(id)
        return empleado
    }

    //get baneos del empleado
    fun getBaneos(id: Int): List<BaneoDetail> {
        val dbHelper = DatabaseHelper(context, dbName)
        val baneos = dbHelper.getBaneos(id)
        return baneos
    }

    //obtenemos la programacion del empleado si la fecha actual se encuentra dentro del rango
    fun getProgramacion(id: Int, inicioOverlay: Int, finOverlay: Int): ProgramacionDetail? {
        val dbHelper = DatabaseHelper(context, dbName)
        val programacion = dbHelper.getProgramacion(id, inicioOverlay, finOverlay)
        return programacion
    }

    //obtiene las marcaciones del empleado
    fun getMarcaciones(id: Int): List<MarcacionDetail> {
        val dbHelper = DatabaseHelper(context, dbName)
        val marcaciones = dbHelper.getMarcaciones(id)
        return marcaciones
    }

    //botiene las maraciones del usuario el dia de hoy
    fun getMarcacionesHoy(userId: Int, servicioTipoId: Int, sedeId: Int): List<MarcacionDetail> {
        val dbHelper = DatabaseHelper(context, dbName)
        val marcaciones = dbHelper.getMarcacionesHoy(userId, servicioTipoId, sedeId)
        return marcaciones
    }

    //obtiene el horario del servicio
    fun getHorariosComida(): List<HorarioDetail> {
        val dbHelper = DatabaseHelper(context, dbName)
        val horarioComida = dbHelper.getHorariosServicio(2)//2:alimentacion
        return horarioComida
    }

    fun getHorariosAsistencia(turnoId: Int): List<HorarioDetail> {
        val dbHelper = DatabaseHelper(context, dbName)
        val horarioComida = dbHelper.getHorariosTurno(turnoId)//turno del empleado
        return horarioComida
    }

    //obtiene el horario del servicio y turno
    fun getHorariosServicioTurno(servicioTipoId: Int, turnoId: Int): List<HorarioDetail> {
        val dbHelper = DatabaseHelper(context, dbName)
        val horarioServicioTurno = dbHelper.getHorariosServicioTurno(servicioTipoId, turnoId)
        return horarioServicioTurno
    }

    fun getEmpleadoTurno(empleado: EmpleadoDetail, programacion: ProgramacionDetail): Int {
        if(empleado.turnoId == 3) //turno D/N
        {
            val dbHelper = DatabaseHelper(context, dbName)
            return dbHelper.getProgramacionTurno(programacion.id)
        } else {
            return empleado.turnoId
        }
    }


    /**
     * INSERTAR
     */
    fun insertMarcacion(marcacion: MarcacionDetail, onResult: (Boolean) -> Unit){
        viewModelScope.launch(Dispatchers.IO) {
            val dbHelper = DatabaseHelper(context, dbName)
            val result = dbHelper.insertMarcacion(marcacion)
            withContext(Dispatchers.Main) {
                onResult(result != -1L)
            }
        }
    }

    /**
     * SINCRONIZAR
     */
    suspend fun syncData(conImagen: Boolean, onResult: (Boolean, String?) -> Unit) {
        //otenemos el token
        val token = _userDetail.value?.token ?: ""
        //marcaciones a cargar VACIO
        var nuevasMarcaciones = emptyList<MarcacionDetail>()

        //verificamos que la base de datos existe
        val dbFile = context.getDatabasePath(dbName)
        val dbHelper = DatabaseHelper(context, dbName)

        val result = dbFile.exists()
        if(result) {
            nuevasMarcaciones = try {
                //obtenemos la data nueva a ser enviada
                dbHelper.getMarcacionesToInsert()
            } catch (e: Exception) {
                emptyList()
            }
        }

        //si no existe continua con la sincronizacion y solo descarga
        var callUpload: Call<ResponseBody>? = null

        if(conImagen) {
            // Convertir la lista de marcaciones a JSON
            val json = Gson().toJson(nuevasMarcaciones)
            val requestBody = json.toRequestBody("application/json".toMediaTypeOrNull())

            //obtener las imagenes
            val imagesParts = mutableListOf<MultipartBody.Part>()

            nuevasMarcaciones.forEach { marcacion ->
                val imagePath = marcacion.imagenReferencial
                if (imagePath.isNotEmpty()) {
                    val imageFile = File(imagePath)
                    if (imageFile.exists()) {

                        //comprimir la imagen
                        val compressedFile = reducirTamanioYComprimirImagen(context, imageFile, maxWidth = 1200, maxHeight = 1200, calidad = 70)

                        //
                        val requestFile = compressedFile.asRequestBody("image/jpeg".toMediaTypeOrNull())
                        val imagePart = MultipartBody.Part.createFormData("imagenes[]", imageFile.name, requestFile)
                        imagesParts.add(imagePart)
                    }
                }
            }

            //enviamos la data nueva
            callUpload = apiService.uploadImages("Bearer $token", requestBody, imagesParts)

        } else {
            val jsonObject = mapOf("marcaciones" to nuevasMarcaciones)
            val json = Gson().toJson(jsonObject)
            val requestBody = json.toRequestBody("application/json".toMediaTypeOrNull())

            //enviamos la data nueva
            callUpload = apiService.upload("Bearer $token", requestBody)
        }

        callUpload.enqueue(object : Callback<ResponseBody> {
            //si es correcto UPLOAD
            override fun onResponse(call: Call<ResponseBody>, response: Response<ResponseBody>) {
                if (response.isSuccessful) {
                    viewModelScope.launch(Dispatchers.IO) {
                        // SQLite puede tener miles de filas; no bloquear el hilo principal durante sincronizacion.
                        if(result) {
                            try {
                                dbHelper.clearMarcacionesToInsert()
                            } catch (e: Exception) {
                                withContext(Dispatchers.Main) {
                                    onResult(false, "No se pudo acceder a la base de datos")
                                }
                                return@launch
                            }
                        }

                        // Después de un UPLOAD exitoso, iniciar la descarga
                        val callDownload = apiService.download("Bearer $token")

                        callDownload.enqueue(object : Callback<ResponseBody> {
                            //si es correcto DOWNLOAD
                            override fun onResponse(call: Call<ResponseBody>, response: Response<ResponseBody>) {
                                if (response.isSuccessful) {

                                    viewModelScope.launch(Dispatchers.IO) {
                                        try {

                                            val inputStream = response.body()?.byteStream()
                                            val file = File(context.getDatabasePath("hcaylludb.sqlite").absolutePath)

                                            if (inputStream != null) {
                                                val outputStream = FileOutputStream(file)
                                                inputStream.copyTo(outputStream)
                                                outputStream.close()
                                                inputStream.close()
                                            }

                                            DatabaseHelper(context, dbName).prepareForUse()
                                            _databaseStatus.update { 2 }//db actualizada
                                            withContext(Dispatchers.Main) {
                                                onResult(true, null)
                                            }

                                        } catch (e: Exception) {
                                            withContext(Dispatchers.Main) {
                                                onResult(false, "Error al descargar la base de datos: ${e.localizedMessage}")
                                            }
                                        }
                                    }

                                } else {
                                    // Leer el mensaje de error del servidor si falla DOWNLOAD
                                    val errorMessage = parseError(response.errorBody())
                                    onResult(false, errorMessage)
                                }
                            }

                            //si falla DOWNLOAD
                            override fun onFailure(call: Call<ResponseBody>, t: Throwable) {
                                onResult(false, "Error de conexión: ${t.localizedMessage}")
                                Log.d("Errord e conexión ", "Error de conexión: ${t.localizedMessage}")
                            }
                        })
                    }

                }  else {
                    // Leer el mensaje de error del servidor si falla UPLOAD
                    val errorMessage = parseError(response.errorBody())
                    onResult(false, errorMessage)
                }
            }

            //Si falla UPLOAD
            override fun onFailure(call: Call<ResponseBody>, t: Throwable) {
                onResult(false, "Error de conexión: ${t.localizedMessage}")
                Log.d("Errord e conexión ", "Error de conexión: ${t.localizedMessage}")
            }
        })
    }

    fun downloadDailyReport(format: String, onResult: (Boolean, String?) -> Unit) {
        val user = _userDetail.value
        val normalizedFormat = if (format == "pdf") "pdf" else "xlsx"
        val extension = if (normalizedFormat == "pdf") "pdf" else "xlsx"
        val mimeType = if (normalizedFormat == "pdf") {
            "application/pdf"
        } else {
            "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
        }

        if (user == null) {
            onResult(false, "Sesión inválida")
            return
        }

        val dbFile = context.getDatabasePath(dbName)
        if (!dbFile.exists()) {
            onResult(false, "Sin base local. Sincroniza primero.")
            return
        }

        viewModelScope.launch(Dispatchers.IO) {
            try {
                val dbHelper = DatabaseHelper(context, dbName)
                val rows = dbHelper.getReporteMarcacionesHoy(
                    user.id,
                    user.orgServicioId,
                    user.sedeId,
                    user.orgServicioNombre,
                    user.sedeNombre
                )

                val downloadsDir = context.getExternalFilesDir(Environment.DIRECTORY_DOWNLOADS)
                    ?: File(context.filesDir, "downloads")
                downloadsDir.mkdirs()
                val timestamp = SimpleDateFormat("yyyyMMdd_HHmmss", Locale.getDefault()).format(Date())
                val file = File(downloadsDir, "marcaciones_dia_$timestamp.$extension")

                if (normalizedFormat == "pdf") {
                    writeDailyPdf(file, rows, user)
                } else {
                    writeDailyXlsx(file, rows, user)
                }

                withContext(Dispatchers.Main) {
                    openReportFile(file, mimeType)
                    onResult(true, "Archivo generado: ${file.name}")
                }
            } catch (e: Exception) {
                withContext(Dispatchers.Main) {
                    onResult(false, "No se pudo generar reporte: ${e.localizedMessage}")
                }
            }
        }
    }

    private fun reportHeaders(): List<String> = listOf(
        "TIPO",
        "CATEGORÍA",
        "DOCUMENTO",
        "NUMERO",
        "NOMBRE",
        "APELLIDO PATERNO",
        "APELLIDO MATERNO",
        "AREA",
        "CARGO",
        "SERVICIO",
        "SEDE",
        "FECHA",
        "ESTADO",
        "REGISTRADOR"
    )

    private fun reportValues(row: MarcacionReportRow): List<String> = listOf(
        row.tipo,
        row.categoria,
        row.documento,
        row.numero,
        row.nombre,
        row.apellidoPaterno,
        row.apellidoMaterno,
        row.area,
        row.cargo,
        row.servicio,
        row.sede,
        row.fecha,
        row.estado,
        row.registrador
    )

    private fun writeDailyXlsx(file: File, rows: List<MarcacionReportRow>, user: UserDetail) {
        val today = SimpleDateFormat("dd/MM/yyyy", Locale.getDefault()).format(Date())
        val table = mutableListOf<List<String>>()
        table.add(listOf("Marcaciones del día $today - ${user.orgNombre}"))
        table.add(emptyList())
        table.add(reportHeaders())
        if (rows.isEmpty()) {
            table.add(listOf("Sin registros"))
        } else {
            table.addAll(rows.map { reportValues(it) })
        }

        val sheetRows = table.mapIndexed { rowIndex, row ->
            val cells = row.mapIndexed { columnIndex, value ->
                val ref = "${excelColumn(columnIndex + 1)}${rowIndex + 1}"
                """<c r="$ref" t="inlineStr"><is><t>${xmlEscape(value)}</t></is></c>"""
            }.joinToString("")
            """<row r="${rowIndex + 1}">$cells</row>"""
        }.joinToString("")

        val sheetXml = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"
 xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
<sheetData>$sheetRows</sheetData>
</worksheet>"""

        ZipOutputStream(FileOutputStream(file)).use { zip ->
            zipEntry(zip, "[Content_Types].xml", """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
<Default Extension="xml" ContentType="application/xml"/>
<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
</Types>""")
            zipEntry(zip, "_rels/.rels", """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>""")
            zipEntry(zip, "xl/workbook.xml", """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"
 xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
<sheets><sheet name="Marcaciones" sheetId="1" r:id="rId1"/></sheets>
</workbook>""")
            zipEntry(zip, "xl/_rels/workbook.xml.rels", """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
</Relationships>""")
            zipEntry(zip, "xl/worksheets/sheet1.xml", sheetXml)
        }
    }

    private fun writeDailyPdf(file: File, rows: List<MarcacionReportRow>, user: UserDetail) {
        val today = SimpleDateFormat("dd/MM/yyyy", Locale.getDefault()).format(Date())
        val lines = mutableListOf("Marcaciones del día $today - ${user.orgNombre}", "")
        lines.add(reportHeaders().joinToString(" | "))
        lines.add("-".repeat(180))
        if (rows.isEmpty()) {
            lines.add("Sin registros")
        } else {
            lines.addAll(rows.map { reportValues(it).joinToString(" | ") })
        }

        val document = PdfDocument()
        val paint = Paint().apply {
            color = Color.BLACK
            textSize = 6f
            isAntiAlias = true
        }
        val pageWidth = 842
        val pageHeight = 595
        val marginX = 24f
        val lineHeight = 10f
        val maxLines = ((pageHeight - 48) / lineHeight).toInt()

        lines.chunked(maxLines).forEachIndexed { pageIndex, pageLines ->
            val pageInfo = PdfDocument.PageInfo.Builder(pageWidth, pageHeight, pageIndex + 1).create()
            val page = document.startPage(pageInfo)
            var y = 28f
            pageLines.forEach { line ->
                page.canvas.drawText(line.take(230), marginX, y, paint)
                y += lineHeight
            }
            document.finishPage(page)
        }

        FileOutputStream(file).use { output -> document.writeTo(output) }
        document.close()
    }

    private fun zipEntry(zip: ZipOutputStream, name: String, content: String) {
        zip.putNextEntry(ZipEntry(name))
        zip.write(content.toByteArray(Charsets.UTF_8))
        zip.closeEntry()
    }

    private fun excelColumn(index: Int): String {
        var value = index
        var result = ""
        while (value > 0) {
            val remainder = (value - 1) % 26
            result = ('A'.code + remainder).toChar() + result
            value = (value - 1) / 26
        }
        return result
    }

    private fun xmlEscape(value: String): String {
        return value
            .replace("&", "&amp;")
            .replace("<", "&lt;")
            .replace(">", "&gt;")
            .replace("\"", "&quot;")
            .replace("'", "&apos;")
    }

    private fun openReportFile(file: File, mimeType: String) {
        val uri = FileProvider.getUriForFile(
            context,
            "${context.packageName}.fileprovider",
            file
        )
        val intent = Intent(Intent.ACTION_VIEW).apply {
            setDataAndType(uri, mimeType)
            addFlags(Intent.FLAG_GRANT_READ_URI_PERMISSION)
            addFlags(Intent.FLAG_ACTIVITY_NEW_TASK)
        }
        val chooser = Intent.createChooser(intent, "Abrir reporte").apply {
            addFlags(Intent.FLAG_ACTIVITY_NEW_TASK)
        }
        context.startActivity(chooser)
    }

    //----------------------------------------------------------------------

    // Función para extraer el mensaje de error del cuerpo de la respuesta
    private fun parseError(errorBody: ResponseBody?): String {
        return try {
            val jsonObj = JSONObject(errorBody?.string() ?: "{}")
            when {
                jsonObj.has("message") -> jsonObj.getString("message")
                jsonObj.has("detail") -> jsonObj.getString("detail")
                else -> "Error desconocido"
            }
        } catch (e: Exception) {
            "Error desconocido"
        }
    }

    private suspend fun reducirTamanioYComprimirImagen(context: Context, imageFile: File, maxWidth: Int, maxHeight: Int, calidad: Int = 70): File {
        // Decodificar la imagen sin cargarla en memoria completamente
        val opciones = BitmapFactory.Options().apply { inJustDecodeBounds = true }
        BitmapFactory.decodeFile(imageFile.absolutePath, opciones)

        // Calcular el factor de escalado
        val scaleFactor = maxOf(opciones.outWidth / maxWidth, opciones.outHeight / maxHeight, 1)

        // Decodificar la imagen con el nuevo tamaño
        opciones.inJustDecodeBounds = false
        opciones.inSampleSize = scaleFactor
        val bitmapReducido = BitmapFactory.decodeFile(imageFile.absolutePath, opciones)

        // Comprimir la imagen redimensionada
        val archivoRedimensionado = File(context.cacheDir, "resized_${imageFile.name}")
        withContext(Dispatchers.IO) {
            FileOutputStream(archivoRedimensionado).use { out ->
                bitmapReducido.compress(Bitmap.CompressFormat.JPEG, calidad, out)
            }
        }

        // Comprimir con Compressor para mejorar la optimización
        return Compressor.compress(context, archivoRedimensionado) {
            quality(calidad) // Reduce la calidad
        }
    }
}
