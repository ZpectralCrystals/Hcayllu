package com.farmhouse.hcaylluapp.screens

import android.Manifest
import android.content.Context
import android.content.pm.PackageManager
import android.widget.Toast
import androidx.activity.compose.rememberLauncherForActivityResult
import androidx.activity.result.contract.ActivityResultContracts
import androidx.compose.foundation.background
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.PaddingValues
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.offset
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.size
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.foundation.verticalScroll
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.outlined.Autorenew
import androidx.compose.material.icons.outlined.Bed
import androidx.compose.material.icons.outlined.DirectionsCar
import androidx.compose.material.icons.outlined.DomainDisabled
import androidx.compose.material.icons.outlined.FileDownload
import androidx.compose.material.icons.outlined.LocalLaundryService
import androidx.compose.material.icons.outlined.MoreVert
import androidx.compose.material.icons.outlined.PictureAsPdf
import androidx.compose.material.icons.outlined.QrCodeScanner
import androidx.compose.material.icons.outlined.Restaurant
import androidx.compose.material.icons.outlined.Timer
import androidx.compose.material3.Badge
import androidx.compose.material3.BadgedBox
import androidx.compose.material3.Button
import androidx.compose.material3.Card
import androidx.compose.material3.CardDefaults
import androidx.compose.material3.CircularProgressIndicator
import androidx.compose.material3.DropdownMenu
import androidx.compose.material3.DropdownMenuItem
import androidx.compose.material3.ExperimentalMaterial3Api
import androidx.compose.material3.HorizontalDivider
import androidx.compose.material3.Icon
import androidx.compose.material3.IconButton
import androidx.compose.material3.Scaffold
import androidx.compose.material3.Text
import androidx.compose.material3.TopAppBar
import androidx.compose.material3.TopAppBarDefaults.topAppBarColors
import androidx.compose.runtime.Composable
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.TextButton
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.collectAsState
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.rememberCoroutineScope
import androidx.compose.runtime.setValue
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.style.TextAlign
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import androidx.core.content.ContextCompat
import androidx.navigation.NavHostController
import com.farmhouse.hcaylluapp.components.MarcacionInfo
import com.farmhouse.hcaylluapp.core.navigation.AlimentacionScreen
import com.farmhouse.hcaylluapp.core.navigation.AsistenciaScreen
import com.farmhouse.hcaylluapp.core.navigation.HospedajeScreen
import com.farmhouse.hcaylluapp.core.navigation.LavanderiaScreen
import com.farmhouse.hcaylluapp.core.navigation.TransporteScreen
import com.farmhouse.hcaylluapp.models.MarcacionDetail
import com.farmhouse.hcaylluapp.models.UserDetail
import com.farmhouse.hcaylluapp.viewmodels.DataStoreViewModel
import com.journeyapps.barcodescanner.ScanContract
import com.journeyapps.barcodescanner.ScanOptions
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.launch
import kotlinx.coroutines.withContext

@OptIn(ExperimentalMaterial3Api::class)

@Composable
fun MainScreen (navController: NavHostController, viewModel: DataStoreViewModel) {
    //Contexto
    val context = LocalContext.current
    //Version de la app
    val appVersion = getAppVersion(context)
    //Opciones de menú desplegable
    val actionList = listOf( "Cerrar sesión" )
    //Cargando
    var loading by remember { mutableStateOf(false) }
    var reportLoading by remember { mutableStateOf(false) }

    //Para lanzar sincronizacion dentro de la vista
    val coroutineScope = rememberCoroutineScope()

    //Obtener datos del usuario
    val userData = viewModel.userDetail.collectAsState().value
    //Obtenemos el status de la base de datos
    val databaseStatus by viewModel.databaseStatus.collectAsState()
    //Obtenemos el status de la app
    val appStatus by viewModel.appStatus.collectAsState()

    var marcaciones by remember { mutableStateOf<List<MarcacionDetail>>(emptyList()) }

    // Función para cargar las marcaciones
    suspend fun loadMarcaciones() {
        if (userData != null) {
            try {
                marcaciones = withContext(Dispatchers.IO) {
                    viewModel.getMarcacionesHoy(
                        userData.id,
                        userData.orgServicioId,
                        userData.sedeId
                    )
                }
            } catch (e: Exception) {
                Toast.makeText(context, "No se pudieron cargar las marcaciones.", Toast.LENGTH_SHORT).show()
                marcaciones = emptyList() // Asegurarse de que la lista quede vacía
            }
        }
    }

    // Cargar automáticamente cuando se entra a la pantalla

    val navBackStackEntry = remember { navController.currentBackStackEntryFlow }.collectAsState(initial = null).value

    LaunchedEffect(navBackStackEntry, databaseStatus, appStatus) {
        if(databaseStatus != 0 && appStatus) {
            loadMarcaciones()
        }
    }


    //Ejecutamos las funciones de validacion
    LaunchedEffect (Unit) {
        try {
            withContext(Dispatchers.IO) {
                viewModel.checkApp()//Verificamos si la app esta actualziada
                viewModel.checkDatabase()//Verificamos si existe la base de datos, es del mismo tipo de servicio y no hay datos pendientes de subir
            }
        } catch (e: Exception) {
            Toast.makeText(context, "Ocurrio un error durante la validación", Toast.LENGTH_LONG).show()
        }
    }

    //Validamos que tiene permisos de la camara
    val permisoInicial = ContextCompat.checkSelfPermission(
        context,
        Manifest.permission.CAMERA
    ) == PackageManager.PERMISSION_GRANTED

    var permisoCamara by remember { mutableStateOf(permisoInicial) }

    val permissionLauncher = rememberLauncherForActivityResult(
        ActivityResultContracts.RequestPermission()
    ) { granted -> permisoCamara = granted }

    //Escaneo de codigo QR
    val scanLauncher = rememberLauncherForActivityResult(
        contract = ScanContract(),
        onResult = { result ->
            if(result.contents != null) {
                val idEmpleado = viewModel.checkEmpleado(result.contents)
                if(idEmpleado != 0) {//se encontro el empleado
                    // Usamos 'let' para ejecutar el bloque solo si userData no es nulo
                    userData?.let { user ->
                        when (user.orgServicioId) {
                            0 -> navController.navigate(AsistenciaScreen(idEmpleado))
                            1 -> navController.navigate(HospedajeScreen(idEmpleado))
                            2 -> navController.navigate(AlimentacionScreen(idEmpleado))
                            3 -> navController.navigate(TransporteScreen(idEmpleado))
                            4 -> navController.navigate(LavanderiaScreen(idEmpleado))
                            else -> Toast.makeText(context, "No tienes asignado un servicio", Toast.LENGTH_LONG).show()
                        }
                    } ?: run {
                        // Opcional: Manejar el caso en que userData sea nulo
                        Toast.makeText(context, "Error: No se pudo obtener la información del usuario.", Toast.LENGTH_LONG).show()
                    }
                } else {
                    Toast.makeText(context, "No se encontro el empleado", Toast.LENGTH_LONG).show()
                }
            } else {
                Toast.makeText(context, "No se escaneo nada", Toast.LENGTH_LONG).show()
            }
        }
    )

    Scaffold (
        modifier = Modifier.fillMaxSize(),
        topBar = {
            TopAppBar(
                colors = topAppBarColors(
                    containerColor = MaterialTheme.colorScheme.primaryContainer,
                    titleContentColor = MaterialTheme.colorScheme.primary,
                    actionIconContentColor = MaterialTheme.colorScheme.primary
                ),
                title = {
                    Row (
                        verticalAlignment = Alignment.CenterVertically,
                        horizontalArrangement = Arrangement.spacedBy(8.dp)
                    )
                    {
                        GetUserIcon(userData)
                        Column {
                            Text(userData?.orgServicioNombre?:"-", fontSize = 19.sp, lineHeight = 19.sp)
                            Text(
                                "Versión: $appVersion",
                                fontSize = 13.sp,
                                lineHeight = 13.sp,
                                color = if(appStatus) MaterialTheme.colorScheme.secondary else Color.Red
                            )
                        }
                    }
                },
                actions = {
                    if (userData != null) {
                        //tiene asignado un tipo de serivio
                        if(userData.orgServicioId < 99) {
                            //Sincronizar
                            IconButton(
                                onClick = {
                                    loading = true
                                    //lanza sincronizacion
                                    coroutineScope.launch {
                                        try {
                                            viewModel.syncData(userData.orgServicioId == 4) { success, error ->
                                                loading = false
                                                if (success) {
                                                    Toast.makeText(
                                                        context,
                                                        "Sincronización exitosa",
                                                        Toast.LENGTH_SHORT
                                                    ).show()

                                                    //viewModel.checkApp()//Verificamos si la app esta actualziada
                                                } else {
                                                    Toast.makeText(
                                                        context,
                                                        "Sincronización fallida: $error",
                                                        Toast.LENGTH_SHORT
                                                    ).show()
                                                }
                                            }
                                        } catch (e: Exception) {
                                            loading = false
                                            Toast.makeText(context, "Error de sincronización: ${e.message}", Toast.LENGTH_LONG).show()
                                        }
                                    }
                                },
                                enabled = !loading
                            ) {
                                BadgedBox(
                                    badge = {
                                        if(databaseStatus == 0) {
                                            Badge(
                                                modifier = Modifier.offset(
                                                    x = (-1).dp,
                                                    y = (-2).dp
                                                ).size(10.dp),
                                                containerColor = Color.Red,
                                                contentColor = Color.White,
                                            )
                                        } else if (databaseStatus == 1) {
                                            Badge(
                                                modifier = Modifier.offset(
                                                    x = (-1).dp,
                                                    y = (-2).dp
                                                ).size(10.dp),
                                                containerColor = Color.Green,
                                                contentColor = Color.White,
                                            )
                                        }
                                    }
                                ) {
                                    Icon(imageVector = Icons.Outlined.Autorenew, contentDescription = null)
                                }
                            }
                        }

                        //Si el menu desplegable esta visible
                        val isExpanded = remember {
                            mutableStateOf(false)
                        }
                        IconButton(onClick = { isExpanded.value = true }) {
                            Icon(imageVector = Icons.Outlined.MoreVert, contentDescription = null)
                        }
                        //Menu desplegable
                        DropdownMenu(
                            expanded = isExpanded.value,
                            onDismissRequest = { isExpanded.value = false }
                        ) {
                            actionList.forEach{ action ->
                                DropdownMenuItem(
                                    text = { Text(action) },
                                    onClick = {
                                        isExpanded.value = false
                                        //Cerrar sesión
                                        viewModel.logout(navController)
                                    }
                                )
                            }
                        }
                    }
                }
            )
        },
        content = { innerPadding ->
            Column (
                modifier = Modifier.fillMaxSize().padding(innerPadding).verticalScroll(
                    rememberScrollState()
                ),
                horizontalAlignment = Alignment.CenterHorizontally,
                verticalArrangement = Arrangement.Top
            )
            {
                if(loading) {
                    Box(
                        modifier = Modifier.padding(vertical = 15.dp)
                    ) {
                        Row (
                            verticalAlignment = Alignment.CenterVertically,
                            horizontalArrangement = Arrangement.spacedBy(10.dp)
                        ) {
                            CircularProgressIndicator(
                                modifier = Modifier.width(30.dp),
                            )
                            Text("Sincronizando...", fontSize = 16.sp, lineHeight = 14.sp)
                        }
                    }

                }
                //TARGETA USER
                Card (
                    colors = CardDefaults.cardColors(containerColor = MaterialTheme.colorScheme.surfaceVariant),
                    modifier = Modifier.fillMaxWidth().padding(15.dp)
                ) {
                    Column (
                        modifier = Modifier.padding(15.dp)
                    )
                    {
                        if (userData != null) {
                            Row (verticalAlignment = Alignment.CenterVertically) {
                                Box(
                                    modifier = Modifier.height(35.dp).width(35.dp).background(color = Color.LightGray, shape = RoundedCornerShape(5.dp)).padding(5.dp),
                                    contentAlignment = Alignment.CenterStart,
                                ) {
                                    Text(userData.apodo, fontSize = 14.sp, fontWeight = FontWeight.W600, color = Color.Gray, textAlign = TextAlign.Center, modifier = Modifier.align(Alignment.Center))
                                }
                                Spacer(modifier = Modifier.width(10.dp))
                                Column {
                                    Text("${userData.identidadTipo}: ${userData.numeroDocumento}", fontSize = 12.sp, color = Color.Gray, lineHeight = 12.sp)
                                    Text(userData.nombre, fontSize = 14.sp, lineHeight = 14.sp)
                                }
                            }
                            Spacer(modifier = Modifier.height(10.dp))
                            Text(userData.orgServicioNombre, fontSize = 12.sp, color = Color.Gray, lineHeight = 12.sp)
                            Text(userData.orgNombre, fontSize = 14.sp, lineHeight = 14.sp )
                            Spacer(modifier = Modifier.height(10.dp))
                            Text("SEDE", fontSize = 12.sp, color = Color.Gray, lineHeight = 12.sp)
                            Text(userData.sedeNombre, fontSize = 14.sp, lineHeight = 14.sp )
                        } else {
                            // Muestra un indicador de carga mientras se obtiene la información del usuario
                            CircularProgressIndicator()
                        }
                    }
                }
                if(userData != null ) {
                    if(userData.orgServicioId < 99){

                        //BOTON SCANEAR QR
                        Box(
                            modifier = Modifier.fillMaxWidth().padding(horizontal = 15.dp)
                        ) {
                            Button(
                                onClick = {
                                    val options = ScanOptions()
                                    options.setDesiredBarcodeFormats(ScanOptions.QR_CODE)
                                    options.setPrompt("Escanea el código QR")
                                    options.setCameraId(0)
                                    options.setBeepEnabled(true)
                                    options.setBarcodeImageEnabled(true)
                                    options.setOrientationLocked(false)
                                    scanLauncher.launch(options)
                                },
                                enabled = databaseStatus != 0 && permisoCamara && appStatus,
                                modifier = Modifier.fillMaxWidth(),
                                contentPadding = PaddingValues(vertical = 12.dp)
                            ) {
                                Row(
                                    verticalAlignment = Alignment.CenterVertically,
                                    horizontalArrangement = Arrangement.spacedBy(8.dp)
                                )
                                {
                                    Icon(
                                        imageVector = Icons.Outlined.QrCodeScanner,
                                        contentDescription = null
                                    )
                                    Text(
                                        "ESCANEAR QR",
                                        fontSize = 18.sp,
                                        fontWeight = FontWeight.W500
                                    )
                                }
                            }
                        }

                        Spacer(modifier = Modifier.height(10.dp))

                        //REPORTE DEL DIA
                        Card(
                            colors = CardDefaults.cardColors(containerColor = MaterialTheme.colorScheme.surfaceVariant),
                            modifier = Modifier.fillMaxWidth().padding(horizontal = 15.dp)
                        ) {
                            Column(
                                modifier = Modifier.padding(12.dp),
                                verticalArrangement = Arrangement.spacedBy(10.dp)
                            ) {
                                Text("Reporte del día", fontSize = 14.sp, fontWeight = FontWeight.W600)
                                Row(
                                    horizontalArrangement = Arrangement.spacedBy(10.dp),
                                    modifier = Modifier.fillMaxWidth()
                                ) {
                                    Button(
                                        onClick = {
                                            reportLoading = true
                                            viewModel.downloadDailyReport("xlsx") { success, message ->
                                                reportLoading = false
                                                Toast.makeText(
                                                    context,
                                                    message ?: if (success) "Reporte Excel generado" else "No se pudo generar reporte",
                                                    Toast.LENGTH_LONG
                                                ).show()
                                            }
                                        },
                                        enabled = !reportLoading,
                                        modifier = Modifier.weight(1f),
                                        contentPadding = PaddingValues(vertical = 10.dp)
                                    ) {
                                        Icon(imageVector = Icons.Outlined.FileDownload, contentDescription = null)
                                        Spacer(modifier = Modifier.width(6.dp))
                                        Text("Excel", fontSize = 14.sp)
                                    }
                                    Button(
                                        onClick = {
                                            reportLoading = true
                                            viewModel.downloadDailyReport("pdf") { success, message ->
                                                reportLoading = false
                                                Toast.makeText(
                                                    context,
                                                    message ?: if (success) "Reporte PDF generado" else "No se pudo generar reporte",
                                                    Toast.LENGTH_LONG
                                                ).show()
                                            }
                                        },
                                        enabled = !reportLoading,
                                        modifier = Modifier.weight(1f),
                                        contentPadding = PaddingValues(vertical = 10.dp)
                                    ) {
                                        Icon(imageVector = Icons.Outlined.PictureAsPdf, contentDescription = null)
                                        Spacer(modifier = Modifier.width(6.dp))
                                        Text("PDF", fontSize = 14.sp)
                                    }
                                }
                                if (reportLoading) {
                                    Row(
                                        verticalAlignment = Alignment.CenterVertically,
                                        horizontalArrangement = Arrangement.spacedBy(8.dp)
                                    ) {
                                        CircularProgressIndicator(modifier = Modifier.size(18.dp))
                                        Text("Generando reporte...", fontSize = 12.sp, color = Color.Gray)
                                    }
                                }
                            }
                        }

                        //SOLICITAR PERMISO DE CAMARA
                        if(!permisoCamara) {
                            Box(
                                modifier = Modifier.fillMaxWidth().padding(horizontal = 15.dp)
                            ) {
                                TextButton(
                                    onClick = {
                                        permissionLauncher.launch(Manifest.permission.CAMERA)
                                    },
                                    modifier = Modifier.fillMaxWidth(),
                                    contentPadding = PaddingValues(vertical = 12.dp),
                                ) {
                                    Text("Solicitar permisos de cámara")
                                }
                            }
                        }

                        Spacer(modifier = Modifier.height(20.dp))
                        //DATOS ENCONTRADOS
                        Column {


                            /*
                            Button(onClick = {
                                // Necesitas lanzar una corrutina para usar `suspend` en Composable
                                coroutineScope.launch {
                                    loadMarcaciones()
                                }
                            },
                                enabled = databaseStatus != 0 && permisoCamara && appStatus

                            ) {
                                Text("Recargar marcaciones")
                            }

                             */


                            // Aquí muestra tus marcaciones...
                            if (marcaciones.isNotEmpty()) {
                                marcaciones.forEach { marcacion ->
                                    MarcacionInfo(marcacion, true)
                                }
                            } else {
                                Box(
                                    modifier = Modifier.fillMaxWidth().padding(
                                        start = 20.dp,
                                        end = 20.dp,
                                        bottom = 15.dp,
                                        top = 10.dp
                                    ),
                                    contentAlignment = Alignment.Center
                                )
                                {
                                    Text("No se encontraron registros", color = Color.Gray)
                                }
                            }
                        }


                    }
                }
            }
        }
    )
}

@Composable
fun GetUserIcon(data: UserDetail?) {
    val icon = when (data?.orgServicioId) {
        0 -> Icons.Outlined.Timer // Asistencia
        1 -> Icons.Outlined.Bed // Hospedaje
        2 -> Icons.Outlined.Restaurant // Alimentación
        3 -> Icons.Outlined.DirectionsCar // Transporte
        4 -> Icons.Outlined.LocalLaundryService // Lavandería
        else -> Icons.Outlined.DomainDisabled // Caso desconocido o `data == null`
    }
    Icon(imageVector = icon, contentDescription = null)
}

fun getAppVersion(context: Context): String {
    return try {
        val packageInfo = context.packageManager.getPackageInfo(context.packageName, 0)
        packageInfo.versionName ?: "N/A"
    } catch (e: PackageManager.NameNotFoundException) {
        "N/A" // Retorna un valor por defecto en caso de error
    }
}

