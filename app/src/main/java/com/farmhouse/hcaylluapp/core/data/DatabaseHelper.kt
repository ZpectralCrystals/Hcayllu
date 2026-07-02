package com.farmhouse.hcaylluapp.core.data

import android.content.ContentValues
import android.content.Context
import android.database.sqlite.SQLiteDatabase
import android.database.sqlite.SQLiteOpenHelper
import com.farmhouse.hcaylluapp.models.BaneoDetail
import com.farmhouse.hcaylluapp.models.EmpleadoDetail
import com.farmhouse.hcaylluapp.models.HorarioDetail
import com.farmhouse.hcaylluapp.models.MarcacionDetail
import com.farmhouse.hcaylluapp.models.MarcacionReportRow
import com.farmhouse.hcaylluapp.models.ProgramacionDetail
import com.farmhouse.hcaylluapp.models.ProgramacionTurnoDetail
import java.text.SimpleDateFormat
import java.util.Calendar
import java.util.Locale

class DatabaseHelper (private val context: Context, private val dbName: String) : SQLiteOpenHelper(context, dbName, null, 1) {

    companion object {
        private val indexedDatabaseState = mutableMapOf<String, Long>()
    }

    /**
     * GENERAL
     */
    override fun onCreate(db: SQLiteDatabase) {
        // Ejecutar SQL al crear la BD si es necesario
    }

    override fun onUpgrade(db: SQLiteDatabase, oldVersion: Int, newVersion: Int) {
        // Manejo de actualización de BD
    }

    fun getDatabase(): SQLiteDatabase {
        val dbPath = context.getDatabasePath(dbName).absolutePath
        return SQLiteDatabase.openDatabase(dbPath, null, SQLiteDatabase.OPEN_READWRITE)
    }

    private fun ensurePerformanceIndexes(db: SQLiteDatabase) {
        val dbFile = context.getDatabasePath(dbName)
        val dbPath = dbFile.absolutePath
        val dbVersion = dbFile.lastModified()
        val alreadyIndexed = synchronized(indexedDatabaseState) {
            indexedDatabaseState[dbPath] == dbVersion
        }
        if (alreadyIndexed) return

        // La BD se descarga completa desde el servidor; estos indices locales evitan bloqueos al entrar.
        db.execSQL("CREATE INDEX IF NOT EXISTS idx_marcaciones_user_day ON marcaciones(user_id, servicio_tipo_id, sede_id, fecha)")
        db.execSQL("CREATE INDEX IF NOT EXISTS idx_marcaciones_sync ON marcaciones(sync)")
        db.execSQL("CREATE INDEX IF NOT EXISTS idx_marcaciones_empleado_fecha ON marcaciones(empleado_id, fecha)")

        synchronized(indexedDatabaseState) {
            indexedDatabaseState[dbPath] = dbFile.lastModified()
        }
    }

    private fun dayBounds(): Pair<String, String> {
        val calendar = Calendar.getInstance()
        val dateFormat = SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault())
        calendar.set(Calendar.HOUR_OF_DAY, 0)
        calendar.set(Calendar.MINUTE, 0)
        calendar.set(Calendar.SECOND, 0)
        val inicio = dateFormat.format(calendar.time)
        calendar.set(Calendar.HOUR_OF_DAY, 23)
        calendar.set(Calendar.MINUTE, 59)
        calendar.set(Calendar.SECOND, 59)
        val fin = dateFormat.format(calendar.time)
        return Pair(inicio, fin)
    }

    //elimina la base de datos
    fun deleteDatabase() {
        val databaseFile = context.getDatabasePath(dbName)
        if (databaseFile.exists()) {
            databaseFile.delete()
        }
    }

    //verficiamos que la base de datos sea del mismo tipo de servicio del usuario
    fun getCheckServicio(servicio: Int): Boolean {
        var verificar = false
        val db = getDatabase()
        val cursor = db.rawQuery("SELECT servicio FROM version LIMIT 1", null)
        if (cursor.moveToFirst()) {
            val servicioDB = cursor.getInt(0)
            verificar = servicioDB == servicio
        }
        cursor.close()
        db.close()
        return verificar
    }

    //verificamos que la version corresponde al dia de hoy (version = fecha)
    /*
    fun checkVersion(): Boolean {
        var verificar = false
        //obtenemos la fecha actual
        val calendar = Calendar.getInstance()
        val dateFormat = SimpleDateFormat("yyyy-MM-dd", Locale.getDefault())
        val fechaActual = dateFormat.format(calendar.time)

        val db = getDatabase()
        val cursor = db.rawQuery("SELECT version FROM version LIMIT 1", null)
        if (cursor.moveToFirst()) {
            val versionDB = cursor.getString(0)
            verificar = versionDB == fechaActual
        }
        cursor.close()
        db.close()
        return verificar
    }
    */

    fun getApp(): String {
        var app = "-"
        val db = getDatabase()
        val cursor = db.rawQuery("SELECT app FROM version LIMIT 1", null)
        if (cursor.moveToFirst()) {
            app = cursor.getString(0)
        }
        cursor.close()
        db.close()
        return app
    }

    //buscamos el id de empleado por su codigo desde el lector de QR
    fun checkEmpleado(codigo: String): Int {
        val db = getDatabase()
        val cursor = db.rawQuery("SELECT id FROM empleados WHERE codigo = ?", arrayOf(codigo))
        var result = 0
        if (cursor.moveToFirst()) {
            result = cursor.getInt(0)
        }
        cursor.close()
        db.close()
        return result
    }

    //obtenemos el empleado por su id desde la screen registro
    fun getEmpleado(id: Int): EmpleadoDetail? {
        val db = getDatabase()
        val cursor = db.rawQuery("SELECT * FROM empleados WHERE id = ?", arrayOf(id.toString()))
        var empleado: EmpleadoDetail? = null
        if (cursor.moveToFirst()) {
            empleado = EmpleadoDetail(
                id = cursor.getInt(cursor.getColumnIndexOrThrow("id")),
                codigo = cursor.getString(cursor.getColumnIndexOrThrow("codigo")),
                asocTipo = cursor.getInt(cursor.getColumnIndexOrThrow("asoc_tipo")),
                nroDocumento = cursor.getString(cursor.getColumnIndexOrThrow("nro_documento")),
                nombre = cursor.getString(cursor.getColumnIndexOrThrow("nombre")),
                apaterno = cursor.getString(cursor.getColumnIndexOrThrow("apaterno")),
                amaterno = cursor.getString(cursor.getColumnIndexOrThrow("amaterno")),
                identidadDocumento = cursor.getString(cursor.getColumnIndexOrThrow("identidad_documento")),
                area = cursor.getString(cursor.getColumnIndexOrThrow("area")),
                categoria = cursor.getString(cursor.getColumnIndexOrThrow("categoria")),
                cargo = cursor.getString(cursor.getColumnIndexOrThrow("cargo")),
                turnoId = cursor.getInt(cursor.getColumnIndexOrThrow("turno_id")),
                turno = cursor.getString(cursor.getColumnIndexOrThrow("turno")),
                guardia = cursor.getString(cursor.getColumnIndexOrThrow("guardia")),
                hospedajeId = cursor.getInt(cursor.getColumnIndexOrThrow("hospedaje_id")),
                hospedajeText = cursor.getString(cursor.getColumnIndexOrThrow("hospedaje_text"))
            )
        }
        cursor.close()
        db.close()
        return empleado
    }

    //obtenemos los baneos del empleado de la fecha actual (sin overlap)
    fun getBaneos(id: Int): List<BaneoDetail> {
        //obtenemos la fecha actual
        val calendar = Calendar.getInstance()
        val dateFormat = SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault())
        val fechaActual = dateFormat.format(calendar.time)
        //
        val db = getDatabase()
        val cursor = db.rawQuery("SELECT * FROM baneos WHERE empleado_id = ? AND date(fecha_inicio) <= date(?) AND date(fecha_fin, '+23 hours', '+59 minutes', '+59 seconds') >= date(?)",
            arrayOf(id.toString(), fechaActual, fechaActual))
        var baneos = mutableListOf<BaneoDetail>()
        while (cursor.moveToNext()) {
            val baneo = BaneoDetail(
                id = cursor.getInt(cursor.getColumnIndexOrThrow("id")),
                empleadoId = cursor.getInt(cursor.getColumnIndexOrThrow("empleado_id")),
                fechaInicio = cursor.getString(cursor.getColumnIndexOrThrow("fecha_inicio")),
                fechaFin = cursor.getString(cursor.getColumnIndexOrThrow("fecha_fin")),
                observaciones = cursor.getString(cursor.getColumnIndexOrThrow("observaciones"))
            )
            baneos.add(baneo)
        }
        cursor.close()
        db.close()
        return baneos
    }

    //btenemos la cantidad de marcaciones no sincronizadas
    fun getMarcacionesCountToInsert(): Int {
        val db = getDatabase()
        ensurePerformanceIndexes(db)
        val cursor = db.rawQuery("SELECT COUNT(id) FROM marcaciones WHERE sync = 0", null)

        var count = 0
        if (cursor.moveToFirst()) {
            count = cursor.getInt(0) // Obtiene el resultado de COUNT(*)
        }

        cursor.close()
        db.close()

        return count
    }

    ///obtenemos marcaciones no sincronizadas
    fun getMarcacionesToInsert(): List<MarcacionDetail> {
        val db = getDatabase()
        ensurePerformanceIndexes(db)
        val cursor = db.rawQuery("SELECT * FROM marcaciones WHERE sync = 0", null)

        var marcaciones = mutableListOf<MarcacionDetail>()
        while (cursor.moveToNext()) {
            val marcacion = MarcacionDetail(
                id = cursor.getInt(cursor.getColumnIndexOrThrow("id")),
                empleadoId = cursor.getInt(cursor.getColumnIndexOrThrow("empleado_id")),
                empleadoNombre = cursor.getString(cursor.getColumnIndexOrThrow("empleado_nombre")),
                empleadoProgramacionId = cursor.getInt(cursor.getColumnIndexOrThrow("empleado_programacion_id")),
                asocTipo = cursor.getInt(cursor.getColumnIndexOrThrow("asoc_tipo")),
                servicioTipoId = cursor.getInt(cursor.getColumnIndexOrThrow("servicio_tipo_id")),
                proveedorId = cursor.getInt(cursor.getColumnIndexOrThrow("proveedor_id")),
                sedeId = cursor.getInt(cursor.getColumnIndexOrThrow("sede_id")),
                fecha = cursor.getString(cursor.getColumnIndexOrThrow("fecha")),
                valorReferencia = cursor.getDouble(cursor.getColumnIndexOrThrow("valor_referencial")),
                horarioId = cursor.getInt(cursor.getColumnIndexOrThrow("horario_id")),
                observaciones = cursor.getString(cursor.getColumnIndexOrThrow("observaciones")),
                imagenReferencial = cursor.getString(cursor.getColumnIndexOrThrow("imagen_referencial")),
                userId = cursor.getInt(cursor.getColumnIndexOrThrow("user_id")),
                userSiglas = cursor.getString(cursor.getColumnIndexOrThrow("user_siglas")),
                estado = cursor.getInt(cursor.getColumnIndexOrThrow("estado")),
                sync = cursor.getInt(cursor.getColumnIndexOrThrow("sync"))
            )
            marcaciones.add(marcacion)
        }
        cursor.close()
        db.close()
        return marcaciones
    }

    //
    fun clearMarcacionesToInsert() {
        //update all marcaciones set sync = 1
        val db = getDatabase()
        db.execSQL("UPDATE marcaciones SET sync = 1 WHERE sync = 0")
        db.close()
    }

    //otenemos la programacion del empleado de la si fecha actual se encuentra dentro del rango
    fun getProgramacion(id: Int, inicioOverlap: Int, finOverlap: Int): ProgramacionDetail?{
        //obtenemos la fecha actual
        val calendarInicio = Calendar.getInstance()
        val calendarFin = Calendar.getInstance()

        if(inicioOverlap != 0) {
            // Incrementamos un día
            calendarInicio.add(Calendar.DAY_OF_YEAR, inicioOverlap)
        }

        if(finOverlap != 0) {
            // Incrementamos un día
            calendarFin.add(Calendar.DAY_OF_YEAR, finOverlap)
        }

        val dateFormat = SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault())
        val fechaInicio = dateFormat.format(calendarInicio.time)
        val fechaFin = dateFormat.format(calendarFin.time)

        val db = getDatabase()
        val cursor = db.rawQuery("SELECT * FROM programaciones WHERE empleado_id = ? AND date(fecha_inicio) <= date(?) AND date(fecha_fin, '+23 hours', '+59 minutes', '+59 seconds') >= date(?)",
            arrayOf(id.toString(), fechaInicio, fechaFin))

        var programacion: ProgramacionDetail? = null
        if (cursor.moveToFirst()) {
            programacion = ProgramacionDetail(
                id = cursor.getInt(cursor.getColumnIndexOrThrow("id")),
                empleadoId = cursor.getInt(cursor.getColumnIndexOrThrow("empleado_id")),
                fechaInicio = cursor.getString(cursor.getColumnIndexOrThrow("fecha_inicio")),
                fechaFin = cursor.getString(cursor.getColumnIndexOrThrow("fecha_fin")),
                servicios = cursor.getString(cursor.getColumnIndexOrThrow("servicios"))
            )
        }

        cursor.close()
        db.close()
        return programacion
    }

    //obtenemos las marcaciones del empleado de dos meses antes y dos meses despues de la fecha actual
    fun getMarcaciones(id: Int): List<MarcacionDetail> {
        //obtenemos la fecha actual
        val calendar = Calendar.getInstance()
        val dateFormat = SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault())
        val fechaActual = dateFormat.format(calendar.time)

        // Obtener fecha dos meses antes
        calendar.add(Calendar.MONTH, -2)
        calendar.set(Calendar.HOUR_OF_DAY, 0)
        calendar.set(Calendar.MINUTE, 0)
        calendar.set(Calendar.SECOND, 0)
        val fechaDesde = dateFormat.format(calendar.time)

        // Restablecer el calendario a la fecha actual y obtener fecha dos meses después
        calendar.add(Calendar.MONTH, 4) // +2 desde la fecha actual
        calendar.set(Calendar.HOUR_OF_DAY, 23)
        calendar.set(Calendar.MINUTE, 59)
        calendar.set(Calendar.SECOND, 59)
        val fechaHasta = dateFormat.format(calendar.time)


        val db = getDatabase()
        ensurePerformanceIndexes(db)
        val cursor = db.rawQuery("SELECT * FROM marcaciones WHERE empleado_id = ? AND fecha >= ? AND fecha <= ?",
            arrayOf(id.toString(), fechaDesde, fechaHasta))

        var marcaciones = mutableListOf<MarcacionDetail>()
        while (cursor.moveToNext()) {
            val marcacion = MarcacionDetail(
                id = cursor.getInt(cursor.getColumnIndexOrThrow("id")),
                empleadoId = cursor.getInt(cursor.getColumnIndexOrThrow("empleado_id")),
                empleadoNombre = cursor.getString(cursor.getColumnIndexOrThrow("empleado_nombre")),
                fecha = cursor.getString(cursor.getColumnIndexOrThrow("fecha")),
                horarioId = cursor.getInt(cursor.getColumnIndexOrThrow("horario_id")),
                observaciones = cursor.getString(cursor.getColumnIndexOrThrow("observaciones")),
                userId = cursor.getInt(cursor.getColumnIndexOrThrow("user_id")),
                userSiglas = cursor.getString(cursor.getColumnIndexOrThrow("user_siglas")),
                estado = cursor.getInt(cursor.getColumnIndexOrThrow("estado")),
                sync = cursor.getInt(cursor.getColumnIndexOrThrow("sync"))
            )
            marcaciones.add(marcacion)
        }
        cursor.close()
        db.close()
        return marcaciones
    }

    //obtenemos las marcaciones registradas por un usuario en el dia actual
    fun getMarcacionesHoy(userId: Int, servicioTipoId: Int, sedeId: Int): List<MarcacionDetail> {

        return try {

            val (fechaInicio, fechaFin) = dayBounds()

            val db = getDatabase()
            ensurePerformanceIndexes(db)
            // Solo la pantalla inicial se limita; el reporte diario usa getReporteMarcacionesHoy() sin este limite.
            val cursor = db.rawQuery("SELECT * FROM marcaciones WHERE servicio_tipo_id = ? AND sede_id = ? AND user_id = ? AND fecha >= ? AND fecha <= ? ORDER BY fecha DESC LIMIT 100",
                arrayOf(servicioTipoId.toString(), sedeId.toString(), userId.toString(), fechaInicio, fechaFin))

            var marcaciones = mutableListOf<MarcacionDetail>()
            while (cursor.moveToNext()) {
                val marcacion = MarcacionDetail(
                    id = cursor.getInt(cursor.getColumnIndexOrThrow("id")),
                    empleadoId = cursor.getInt(cursor.getColumnIndexOrThrow("empleado_id")),
                    empleadoNombre = cursor.getString(cursor.getColumnIndexOrThrow("empleado_nombre")),
                    asocTipo = cursor.getInt(cursor.getColumnIndexOrThrow("asoc_tipo")),
                    fecha = cursor.getString(cursor.getColumnIndexOrThrow("fecha")),
                    observaciones = cursor.getString(cursor.getColumnIndexOrThrow("observaciones")),
                    valorReferencia = cursor.getDouble(cursor.getColumnIndexOrThrow("valor_referencial")),
                    horarioId = cursor.getInt(cursor.getColumnIndexOrThrow("horario_id")),
                    userId = cursor.getInt(cursor.getColumnIndexOrThrow("user_id")),
                    userSiglas = cursor.getString(cursor.getColumnIndexOrThrow("user_siglas")),
                    estado = cursor.getInt(cursor.getColumnIndexOrThrow("estado")),
                    sync = cursor.getInt(cursor.getColumnIndexOrThrow("sync"))
                )
                marcaciones.add(marcacion)
            }
            cursor.close()
            db.close()
            return marcaciones

        } catch (e: Exception) {
            e.printStackTrace() // (Opcional) para loggear el error
            return emptyList() // Devuelve una lista vacía si falla
        }
    }

    fun getReporteMarcacionesHoy(
        userId: Int,
        servicioTipoId: Int,
        sedeId: Int,
        servicioNombre: String,
        sedeNombre: String
    ): List<MarcacionReportRow> {
        return try {
            val (fechaInicio, fechaFin) = dayBounds()

            val db = getDatabase()
            ensurePerformanceIndexes(db)
            val cursor = db.rawQuery(
                """
                SELECT
                    CASE WHEN m.asoc_tipo = 0 THEN 'EMPLEADO' ELSE 'VISITANTE' END AS tipo,
                    COALESCE(e.categoria, '-') AS categoria,
                    COALESCE(e.identidad_documento, '-') AS documento,
                    COALESCE(e.nro_documento, '-') AS numero,
                    COALESCE(e.nombre, '-') AS nombre,
                    COALESCE(e.apaterno, '-') AS apellido_paterno,
                    COALESCE(e.amaterno, '-') AS apellido_materno,
                    COALESCE(e.area, '-') AS area,
                    COALESCE(e.cargo, '-') AS cargo,
                    m.fecha AS fecha,
                    CASE WHEN m.estado = 1 THEN 'APP' ELSE 'MANUAL' END AS estado,
                    COALESCE(m.user_siglas, '-') AS registrador
                FROM marcaciones m
                LEFT JOIN empleados e ON e.id = m.empleado_id
                WHERE m.servicio_tipo_id = ?
                  AND m.sede_id = ?
                  AND m.user_id = ?
                  AND m.fecha >= ?
                  AND m.fecha <= ?
                ORDER BY m.fecha DESC
                """.trimIndent(),
                arrayOf(servicioTipoId.toString(), sedeId.toString(), userId.toString(), fechaInicio, fechaFin)
            )

            val rows = mutableListOf<MarcacionReportRow>()
            while (cursor.moveToNext()) {
                rows.add(
                    MarcacionReportRow(
                        tipo = cursor.getString(cursor.getColumnIndexOrThrow("tipo")),
                        categoria = cursor.getString(cursor.getColumnIndexOrThrow("categoria")),
                        documento = cursor.getString(cursor.getColumnIndexOrThrow("documento")),
                        numero = cursor.getString(cursor.getColumnIndexOrThrow("numero")),
                        nombre = cursor.getString(cursor.getColumnIndexOrThrow("nombre")),
                        apellidoPaterno = cursor.getString(cursor.getColumnIndexOrThrow("apellido_paterno")),
                        apellidoMaterno = cursor.getString(cursor.getColumnIndexOrThrow("apellido_materno")),
                        area = cursor.getString(cursor.getColumnIndexOrThrow("area")),
                        cargo = cursor.getString(cursor.getColumnIndexOrThrow("cargo")),
                        servicio = servicioNombre,
                        sede = sedeNombre,
                        fecha = cursor.getString(cursor.getColumnIndexOrThrow("fecha")),
                        estado = cursor.getString(cursor.getColumnIndexOrThrow("estado")),
                        registrador = cursor.getString(cursor.getColumnIndexOrThrow("registrador"))
                    )
                )
            }
            cursor.close()
            db.close()
            rows
        } catch (e: Exception) {
            e.printStackTrace()
            emptyList()
        }
    }

    //insertamos una marcacion
    fun insertMarcacion(marcacion: MarcacionDetail): Long {
        val db = getDatabase()
        val values = ContentValues().apply {
            put("empleado_id", marcacion.empleadoId)
            put("empleado_nombre", marcacion.empleadoNombre)
            put("empleado_programacion_id", marcacion.empleadoProgramacionId)
            put("asoc_tipo", marcacion.asocTipo)
            put("servicio_tipo_id", marcacion.servicioTipoId)
            put("proveedor_id", marcacion.proveedorId)
            put("sede_id", marcacion.sedeId)
            put("fecha", marcacion.fecha)
            put("valor_referencial", marcacion.valorReferencia)
            put("horario_id", marcacion.horarioId)
            put("observaciones", marcacion.observaciones)
            put("imagen_referencial", marcacion.imagenReferencial)
            put("user_id", marcacion.userId)
            put("user_siglas", marcacion.userSiglas)
            put("estado", marcacion.estado)
            put("sync", 0)
        }

        val result = db.insert("marcaciones", null, values)
        db.close()
        return result
    }

    //obtenemos los horarios del servicio
    fun getHorariosServicio(servicioTipoId: Int): List<HorarioDetail> {
        //
        val db = getDatabase()
        val cursor = db.rawQuery("SELECT * FROM horarios WHERE servicio_tipo_id = ?", arrayOf(servicioTipoId.toString()))

        var horarios = mutableListOf<HorarioDetail>()
        while (cursor.moveToNext()) {
            val horarioItem = HorarioDetail(
                id = cursor.getInt(cursor.getColumnIndexOrThrow("id")),
                turnoId = cursor.getInt(cursor.getColumnIndexOrThrow("turno_id")),
                servicioTipoId = cursor.getInt(cursor.getColumnIndexOrThrow("servicio_tipo_id")),
                nombre = cursor.getString(cursor.getColumnIndexOrThrow("nombre")),
                abreviatura = cursor.getString(cursor.getColumnIndexOrThrow("abreviatura")),
                horaInicio = cursor.getString(cursor.getColumnIndexOrThrow("hora_inicio")),
                horaFin = cursor.getString(cursor.getColumnIndexOrThrow("hora_fin"))
            )
            horarios.add(horarioItem)
        }
        cursor.close()
        db.close()
        return horarios
    }

    //obtenemos los horarios del turno donde servicio es null (asistencia)
    fun getHorariosTurno(turnoId: Int): List<HorarioDetail> {
        //
        val db = getDatabase()
        //obtenemos los horarios del turno donde servicio es null (asistencia)
        val cursor = db.rawQuery("SELECT * FROM horarios WHERE turno_id = ? AND servicio_tipo_id = 0", arrayOf(turnoId.toString()))

        var horarios = mutableListOf<HorarioDetail>()
        while (cursor.moveToNext()) {
            val horarioItem = HorarioDetail(
                id = cursor.getInt(cursor.getColumnIndexOrThrow("id")),
                turnoId = cursor.getInt(cursor.getColumnIndexOrThrow("turno_id")),
                servicioTipoId = cursor.getInt(cursor.getColumnIndexOrThrow("servicio_tipo_id")),
                nombre = cursor.getString(cursor.getColumnIndexOrThrow("nombre")),
                abreviatura = cursor.getString(cursor.getColumnIndexOrThrow("abreviatura")),
                horaInicio = cursor.getString(cursor.getColumnIndexOrThrow("hora_inicio")),
                horaFin = cursor.getString(cursor.getColumnIndexOrThrow("hora_fin"))
            )
            horarios.add(horarioItem)
        }
        cursor.close()
        db.close()
        return horarios
    }

    //obtenemos los horarios del servicio y el turno
    fun getHorariosServicioTurno(servicioTipoId: Int, turnoId: Int): List<HorarioDetail> {
        //
        val db = getDatabase()
        val cursor = db.rawQuery("SELECT * FROM horarios WHERE servicio_tipo_id = ? AND turno_id = ?", arrayOf(servicioTipoId.toString(), turnoId.toString()))

        var horarios = mutableListOf<HorarioDetail>()
        while (cursor.moveToNext()) {
            val horarioItem = HorarioDetail(
                id = cursor.getInt(cursor.getColumnIndexOrThrow("id")),
                turnoId = cursor.getInt(cursor.getColumnIndexOrThrow("turno_id")),
                servicioTipoId = cursor.getInt(cursor.getColumnIndexOrThrow("servicio_tipo_id")),
                nombre = cursor.getString(cursor.getColumnIndexOrThrow("nombre")),
                abreviatura = cursor.getString(cursor.getColumnIndexOrThrow("abreviatura")),
                horaInicio = cursor.getString(cursor.getColumnIndexOrThrow("hora_inicio")),
                horaFin = cursor.getString(cursor.getColumnIndexOrThrow("hora_fin"))
            )
            horarios.add(horarioItem)
        }
        cursor.close()
        db.close()
        return horarios
    }

    fun getProgramacionTurno(programacionId: Int): Int {
        //obtenemos la fecha actual
        val calendar = Calendar.getInstance()
        val dateFormat = SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault())
        val fechaActual = dateFormat.format(calendar.time)

        //obtenemos el turno
        val db = getDatabase()
        val cursor = db.rawQuery("SELECT * FROM programacion_turnos WHERE empleado_programacion_id = ? AND date(fecha_inicio) <= date(?) AND date(fecha_fin, '+23 hours', '+59 minutes', '+59 seconds') >= date(?)",
            arrayOf(programacionId.toString(), fechaActual, fechaActual))

        var turno = 2
        if (cursor.moveToFirst()) {
            turno = cursor.getInt(cursor.getColumnIndexOrThrow("turno_id"))
        }

        cursor.close()
        db.close()
        return turno
    }
}
