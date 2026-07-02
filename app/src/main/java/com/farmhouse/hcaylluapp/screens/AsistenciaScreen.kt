package com.farmhouse.hcaylluapp.screens

import android.util.Log
import android.widget.Toast
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.PaddingValues
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.verticalScroll
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.outlined.ArrowBack
import androidx.compose.material.icons.outlined.Close
import androidx.compose.material.icons.outlined.Save
import androidx.compose.material3.Button
import androidx.compose.material3.CircularProgressIndicator
import androidx.compose.material3.ExperimentalMaterial3Api
import androidx.compose.material3.Icon
import androidx.compose.material3.IconButton
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.Scaffold
import androidx.compose.material3.Text
import androidx.compose.material3.TextField
import androidx.compose.material3.TopAppBar
import androidx.compose.material3.TopAppBarDefaults.topAppBarColors
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.collectAsState
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableIntStateOf
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.setValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.tooling.preview.Preview
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import androidx.navigation.NavHostController
import androidx.navigation.compose.rememberNavController
import com.farmhouse.hcaylluapp.components.EmpleadoInfo
import com.farmhouse.hcaylluapp.components.HorarioInfo
import com.farmhouse.hcaylluapp.components.MarcacionInfo
import com.farmhouse.hcaylluapp.components.RestriccionInfo
import com.farmhouse.hcaylluapp.core.data.DataStoreManager
import com.farmhouse.hcaylluapp.models.BaneoDetail
import com.farmhouse.hcaylluapp.models.EmpleadoDetail
import com.farmhouse.hcaylluapp.models.HorarioDetail
import com.farmhouse.hcaylluapp.models.MarcacionDetail
import com.farmhouse.hcaylluapp.models.ProgramacionDetail
import com.farmhouse.hcaylluapp.viewmodels.DataStoreViewModel
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import java.text.SimpleDateFormat
import java.util.Calendar
import java.util.Locale
import com.farmhouse.hcaylluapp.core.Utilidades
import kotlin.math.ln

fun validarReglas(empleado: EmpleadoDetail, programacion: ProgramacionDetail?, ): String {

    if (programacion == null) {
        return "No tiene programación para el presente día"
    }

    return ""
}


@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun AsistenciaScreen (navController: NavHostController, viewModel: DataStoreViewModel, id: Int) {

    //Contexto
    val context = LocalContext.current
    var loading by remember { mutableStateOf(true) }
    var observaciones by remember { mutableStateOf("") }
    var horarioEncontrado by remember { mutableStateOf<HorarioDetail?>(null) }

    //Obtener datos del usuario
    val userData = viewModel.userDetail.collectAsState().value

    //Datos necesarios
    var empleado by remember { mutableStateOf<EmpleadoDetail?>(null) }
    var programacion by remember { mutableStateOf<ProgramacionDetail?>(null) }
    var marcaciones by remember { mutableStateOf<List<MarcacionDetail>>(emptyList()) }
    var baneos by remember { mutableStateOf<List<BaneoDetail>>(emptyList()) }
    var restricciones by remember { mutableStateOf<List<String>>(emptyList()) }
    var horarios by remember { mutableStateOf<List<HorarioDetail>>(emptyList()) }

    LaunchedEffect (Unit) {
        //iniciamos la carga
        loading = true

        /**
         * OBTENEMOS LOS DATOS
         */

        //obtenemos los datos del emleado
        empleado = withContext(Dispatchers.IO) { viewModel.getEmpleado(id) }
        //obtenemos la programacion del empleado (sin overlay)
        programacion = withContext(Dispatchers.IO) { viewModel.getProgramacion(id, 0, 0) }
        //obtenemos las marcaciones del empleado
        marcaciones = withContext(Dispatchers.IO) { viewModel.getMarcaciones(id) }
        //obtenemos los baneos del empleado
        baneos = withContext(Dispatchers.IO) { viewModel.getBaneos(id) }

        /**
         * VALIDAMOS ASISTENCIA
         */
        if(empleado != null) {

            //verificamos que tenga una programacion
            if (programacion == null) {
                restricciones = restricciones + "No tiene programación para el presente día"
            } else {

                val turnoEncontrado = withContext(Dispatchers.IO) { viewModel.getEmpleadoTurno(empleado!!, programacion!!) }

                //horario de asistencia para el turno del personal
                horarios = withContext(Dispatchers.IO) { viewModel.getHorariosAsistencia(turnoEncontrado) }

                //obtenemos el horario segun la hora actual
                horarioEncontrado = Utilidades.obtenerHorario(horarios)

                //nos encontramos dentro del horario
                if (horarioEncontrado == null) {
                    restricciones = restricciones + "Fuera de horario"
                }

                //verificamos que no este baneado
                if (baneos.isNotEmpty()) {
                    restricciones =
                        restricciones + "Presenta una restricción activa: consultar administrador"
                }

                //verificamos que no tenga ya una marcacion para el dia actual
                val calendar = Calendar.getInstance()
                val dateFormat = SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault())
                val fechaActual = dateFormat.format(calendar.time).substring(0, 10)

                var marcacion = false
                marcaciones.forEach {
                    if (it.fecha.substring(0, 10) == fechaActual) {
                        marcacion = true
                    }
                }
                if (marcacion) {
                    restricciones = restricciones + "Ya tiene un registro para el día de hoy"
                }
            }
        }

        //finalizamos la carga
        loading = false
    }


    Scaffold (
        modifier = Modifier.fillMaxSize(),
        topBar = {
            TopAppBar(
                colors = topAppBarColors(
                    containerColor = MaterialTheme.colorScheme.primaryContainer,
                    titleContentColor = MaterialTheme.colorScheme.primary,
                    actionIconContentColor = MaterialTheme.colorScheme.primary,
                    navigationIconContentColor = MaterialTheme.colorScheme.primary
                ),
                navigationIcon = {
                    IconButton(
                        onClick = { navController.popBackStack() }
                    ) {
                        Icon(
                            imageVector = Icons.AutoMirrored.Outlined.ArrowBack,
                            contentDescription = "Regresar"
                        )
                    }
                },
                title = {
                    Column {
                        Text("REGISTRAR", fontSize = 19.sp, lineHeight = 19.sp)
                        Text("ASISTENCIA", fontSize = 13.sp, lineHeight = 13.sp, color = MaterialTheme.colorScheme.secondary)
                    }
                },
                actions = {
                    IconButton(
                        onClick = { navController.popBackStack() }
                    ) {
                        Icon(
                            imageVector = Icons.Outlined.Close,
                            contentDescription = "Cerrar"
                        )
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
                //Cargando
                if(loading) {
                    Box(
                        modifier = Modifier.padding(vertical = 20.dp).fillMaxWidth(),
                        contentAlignment = Alignment.Center

                    ) {
                        Row (
                            verticalAlignment = Alignment.CenterVertically,
                            horizontalArrangement = Arrangement.spacedBy(10.dp)
                        ) {
                            CircularProgressIndicator(
                                modifier = Modifier.width(30.dp),
                            )
                            Text("Cargando...", fontSize = 16.sp, lineHeight = 14.sp)
                        }
                    }

                }

                //Validamo que el empleado se encontro y no es visitante
                if(empleado != null ) {
                    if(empleado?.asocTipo == 0) {
                        //----------------------------------------------------------------------EMPLEADO
                        EmpleadoInfo(empleado!!, programacion)
                        HorarioInfo(horarios)

                        //-------------------------------------------------------------------MARCACIONES
                        Box(
                            modifier = Modifier
                                .fillMaxWidth()
                                .padding(start = 20.dp, end = 20.dp, bottom = 15.dp, top = 10.dp)
                        )
                        {
                            Text("REGISTROS")
                        }
                        if (marcaciones.isNotEmpty()) {
                            marcaciones.forEach { marcacion ->
                                MarcacionInfo(marcacion, false)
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

                        //-----------------------------------------------------------------RESTRICCIONES
                        Box(
                            modifier = Modifier
                                .fillMaxWidth()
                                .padding(start = 20.dp, end = 20.dp, bottom = 15.dp, top = 10.dp)
                        )
                        {
                            Text("RESTRICCIONES")
                        }
                        if (restricciones.isNotEmpty()) {
                            restricciones.forEach { restriccion ->
                                RestriccionInfo(restriccion)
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
                                Text("No se encontraron restricciones", color = Color.Gray)
                            }
                        }
                        //-----------------------------------------------------------------OBSERVACIONES
                        Box(
                            modifier = Modifier
                                .fillMaxWidth()
                                .padding(start = 20.dp, end = 20.dp, bottom = 15.dp, top = 10.dp)
                        )
                        {
                            Text("OBSERVACIONES")
                        }
                        TextField(
                            value = observaciones,
                            enabled = (restricciones.isEmpty()),
                            singleLine = true,
                            onValueChange = { observaciones = it },
                            modifier = Modifier
                                .fillMaxWidth()
                                .padding(start = 20.dp, end = 20.dp, bottom = 15.dp),
                        )
                        //---------------------------------------------------------------------REGISTRAR
                        Box(
                            modifier = Modifier
                                .fillMaxWidth()
                                .padding(horizontal = 15.dp, vertical = 15.dp)
                        ) {
                            Button(
                                enabled = (restricciones.isEmpty()),
                                onClick = {
                                    loading = true
                                    val empleadoId = empleado?.id ?: return@Button
                                    val asocTipo = empleado?.asocTipo ?: return@Button
                                    val empleadoNombre = listOfNotNull(
                                        empleado?.nombre,
                                        empleado?.apaterno,
                                        empleado?.amaterno
                                    ).joinToString(" ")
                                    val programacionId = programacion?.id ?: return@Button
                                    val userId = userData?.id ?: return@Button
                                    val userSiglas = userData.apodo ?: ""

                                    val horario = horarioEncontrado

                                    val nuevaMarcacion = MarcacionDetail(
                                        empleadoId = empleadoId,
                                        empleadoNombre = empleadoNombre,
                                        empleadoProgramacionId = programacionId,
                                        asocTipo = asocTipo,
                                        //servicioTipoId = 0,
                                        //proveedorId = 0,
                                        sedeId = userData.sedeId,
                                        fecha = SimpleDateFormat(
                                            "yyyy-MM-dd HH:mm:ss",
                                            Locale.getDefault()
                                        ).format(Calendar.getInstance().time),
                                        //valorReferencia = 0.0,
                                        horarioId = horario?.id ?: 0,
                                        observaciones = observaciones,
                                        //imagenReferencial = "",
                                        userId = userId,
                                        userSiglas = userSiglas,
                                        estado = 1 //dentro de los parametros esperados
                                        //sync = 0
                                    )
                                    viewModel.insertMarcacion(nuevaMarcacion, { result ->
                                        loading = false
                                        if (result) {
                                            Toast.makeText(
                                                context,
                                                "Registrado correctamente",
                                                Toast.LENGTH_LONG
                                            ).show()
                                            navController.popBackStack()
                                        } else {
                                            Toast.makeText(
                                                context,
                                                "No se pudo registrar!",
                                                Toast.LENGTH_LONG
                                            ).show()
                                        }
                                    })
                                },
                                modifier = Modifier.fillMaxWidth(),
                                contentPadding = PaddingValues(vertical = 12.dp)
                            ) {
                                Row(
                                    verticalAlignment = Alignment.CenterVertically,
                                    horizontalArrangement = Arrangement.spacedBy(8.dp)
                                )
                                {
                                    Icon(
                                        imageVector = Icons.Outlined.Save,
                                        contentDescription = null
                                    )
                                    Text(
                                        "REGISTRAR",
                                        fontSize = 18.sp,
                                        fontWeight = FontWeight.W500
                                    )
                                }
                            }
                        }
                    } else {
                        Box(modifier = Modifier.fillMaxWidth().padding(20.dp), contentAlignment = Alignment.Center) { Text("Asistencia solo para empleados", color = Color.Gray) }
                    }
                } else {
                    Box(modifier = Modifier.fillMaxWidth().padding(20.dp), contentAlignment = Alignment.Center) { Text("No se encontro el empleado", color = Color.Gray) }
                }
            }
        }
    )
}
