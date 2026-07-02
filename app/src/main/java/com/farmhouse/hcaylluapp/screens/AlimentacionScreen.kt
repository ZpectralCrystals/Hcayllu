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
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import androidx.navigation.NavHostController
import com.farmhouse.hcaylluapp.components.EmpleadoInfo
import com.farmhouse.hcaylluapp.components.HorarioInfo
import com.farmhouse.hcaylluapp.components.MarcacionInfo
import com.farmhouse.hcaylluapp.components.RestriccionInfo
import com.farmhouse.hcaylluapp.core.Utilidades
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
import kotlin.math.log

//horario de comidas
val comidas = arrayOf(
    arrayOf("04:30:00", "07:00:00"),
    arrayOf("11:00:00", "15:00:00"),
    arrayOf("17:00:00", "21:00:00")
)

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun AlimentacionScreen (navController: NavHostController, viewModel: DataStoreViewModel, id: Int)
{
    //IDs
    val horarioCenaId = 7//7
    val horarioDesayunoId = 5//5
    val turnoNocheId = 2

    //Contexto
    val context = LocalContext.current
    var loading by remember { mutableStateOf(true) }
    var observaciones by remember { mutableStateOf("") }
    var horarioEncontrado by remember { mutableStateOf<HorarioDetail?>(null) }
    var rachoFrioEnabled by remember { mutableStateOf(false) }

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
        loading = true
        empleado = withContext(Dispatchers.IO) { viewModel.getEmpleado(id) }
        baneos = withContext(Dispatchers.IO) { viewModel.getBaneos(id) }
        horarios = withContext(Dispatchers.IO) { viewModel.getHorariosComida() }//2:alimentacion


        //Existe el empleado
        if(empleado != null) {
            //obtenemos sus marcaciones
            marcaciones = withContext(Dispatchers.IO) { viewModel.getMarcaciones(id) }
            //Es visitante
            if(empleado!!.asocTipo == 2) {
                //obtenemos la programacion
                programacion = withContext(Dispatchers.IO) { viewModel.getProgramacion(id, 0, 0) }
                //si tiene programacion
                if(programacion != null) {
                    //se valida que su pogramacion incluye alimentacion
                    if(!Utilidades.containsNumber(programacion!!.servicios, 2)) {
                        restricciones = restricciones + "Su programación no incluye el servicio de alimentos"
                    }

                } else {
                    restricciones = restricciones + "No tiene programación para el presente día"
                }
                //-------------------------------------
            } else {//Es empleado
                //programacion real
                programacion =  withContext(Dispatchers.IO) { viewModel.getProgramacion(id, 0, 0) }

                //el dia de hoy
                val calendar = Calendar.getInstance()
                val dateFormat = SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault())
                val fechaActual = dateFormat.format(calendar.time).substring(0, 10)//fecha actual en texto

                //existe la programacion para el dia de hoy
                if(programacion != null) {

                    //obtenemos el horario de comidas
                    horarioEncontrado = Utilidades.obtenerHorario(horarios)

                    if(horarioEncontrado != null) {
                        //verficamos si ya hay una marcacion en este horario
                        var marcacionHorario = false
                        marcaciones.forEach {
                            if (it.fecha.substring(0, 10) == fechaActual){//marcacion de hoy
                                if(it.horarioId == horarioEncontrado!!.id) {
                                    marcacionHorario = true
                                }
                            }
                        }
                        if (marcacionHorario) {
                            restricciones = restricciones + "Ya tiene un registro en este horario"
                        }
                        //verificamos si queda un rancho frio para el dia
                        val turnoEncontrado = withContext(Dispatchers.IO) { viewModel.getEmpleadoTurno(empleado!!, programacion!!) }
                        if(turnoEncontrado == turnoNocheId) {//si es turno noche le corresponde rancho
                            rachoFrioEnabled = marcaciones.none {
                                it.fecha.substring(0, 10) == fechaActual && it.horarioId == 0
                            }
                        }
                    } else {
                        restricciones = restricciones + "Fuera de horario"
                    }
                    //--------------------------
                } else {
                    //verificamos si estamos un dia antes o despues de alguna programacion
                    programacion = withContext(Dispatchers.IO) { viewModel.getProgramacion(id, 1, -1) }

                    if(programacion != null) {

                        //comprobamos si estamos un dia antes o un dia despues de la programacion
                        val fechaInicioExtendido = restarDias(programacion!!.fechaInicio, 1).substring(0, 10)
                        val fechaFinExtendido = agregarDias(programacion!!.fechaFin, 1).substring(0, 10)

                        val turnoEncontrado = withContext(Dispatchers.IO) { viewModel.getEmpleadoTurno(empleado!!, programacion!!) }

                        if(fechaActual == fechaInicioExtendido) {//estamos en el dia antes de la fecha de inicio

                            //obtenemos el horario de comidas
                            horarioEncontrado = Utilidades.obtenerHorario(horarios)

                            if(horarioEncontrado != null && horarioEncontrado!!.id == horarioCenaId) {
                                //verficamos si ya hay una marcacion en este horario
                                var marcacionHorario = false
                                marcaciones.forEach {
                                    if (it.fecha.substring(0, 10) == fechaActual){//marcacion de hoy
                                        if(it.horarioId == horarioEncontrado!!.id) {
                                            marcacionHorario = true
                                        }
                                    }
                                }
                                if (marcacionHorario) {
                                    restricciones = restricciones + "Ya tiene un registro en este horario"
                                }

                                //verificamos si queda un rancho frio para el dia
                                if(turnoEncontrado == turnoNocheId) {//si es turno noche le corresponde rancho
                                    rachoFrioEnabled = marcaciones.none {
                                        it.fecha.substring(0, 10) == fechaActual && it.horarioId == 0
                                    }
                                }
                            } else {
                                restricciones = restricciones + "Fuera de horario"
                            }

                        } else if(fechaActual == fechaFinExtendido && turnoEncontrado == turnoNocheId) {//estamos en el dia despues de la fecha de fin y el empleado es turno tarde

                            //obtenemos el horario de comidas
                            horarioEncontrado = Utilidades.obtenerHorario(horarios)

                            if(horarioEncontrado != null && horarioEncontrado!!.id == horarioDesayunoId) {
                                //verficamos si ya hay una marcacion en este horario
                                var marcacionHorario = false
                                marcaciones.forEach {
                                    if (it.fecha.substring(0, 10) == fechaActual){//marcacion de hoy
                                        if(it.horarioId == horarioEncontrado!!.id) {
                                            marcacionHorario = true
                                        }
                                    }
                                }
                                if (marcacionHorario) {
                                    restricciones = restricciones + "Ya tiene un registro en este horario"
                                }
                            } else {
                                restricciones = restricciones + "Fuera de horario"
                            }

                        } else {
                            restricciones = restricciones + "No tiene programación para el presente día - secundario"
                        }

                    } else {
                        restricciones = restricciones + "No tiene programación para el presente día - general"
                    }
                }
                //--------------------------------------
            }

            //verificamos que no este baneado
            if (baneos.isNotEmpty()) {
                restricciones = restricciones + "Presenta una restricción activa: consultar administrador"
            }
        } else {
            restricciones = restricciones + "No se encontró el empleado"
        }



        loading = false
    }

    /**
     * UI
     */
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
                        Text("ALIMENTACIÓN", fontSize = 13.sp, lineHeight = 13.sp, color = MaterialTheme.colorScheme.secondary)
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

                if(empleado != null) {
                    //----------------------------------------------------------------------EMPLEADO
                    EmpleadoInfo(empleado!!, programacion)
                    HorarioInfo(horarios)

                    Row(
                        modifier = Modifier.fillMaxWidth().padding(horizontal = 15.dp),
                        horizontalArrangement = Arrangement.End
                    ) {
                        Button(
                            enabled = rachoFrioEnabled,
                            onClick = {
                                loading = true
                                val empleadoId = empleado?.id ?: return@Button
                                val asocTipo = empleado?.asocTipo ?: return@Button
                                val empleadoNombre = listOfNotNull(empleado?.nombre, empleado?.apaterno, empleado?.amaterno).joinToString(" ")
                                val programacionId = programacion?.id ?: return@Button
                                val userId = userData?.id ?: return@Button
                                val userSiglas = userData.apodo ?: ""

                                val nuevaMarcacion = MarcacionDetail(
                                    empleadoId = empleadoId,
                                    empleadoNombre = empleadoNombre,
                                    empleadoProgramacionId = programacionId,
                                    asocTipo = asocTipo,
                                    servicioTipoId = userData.orgServicioId,
                                    proveedorId = userData.orgId,
                                    sedeId = userData.sedeId,
                                    fecha = SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault()).format(Calendar.getInstance().time),
                                    //valorReferencia = 0.0,
                                    horarioId = 0,
                                    observaciones = observaciones,
                                    //imagenReferencial = "",
                                    userId = userId,
                                    userSiglas = userSiglas,
                                    estado = 1 //dentro de los parametros esperados
                                    //sync = 0
                                )
                                viewModel.insertMarcacion(nuevaMarcacion, { result ->
                                    loading = false
                                    if(result) {
                                        Toast.makeText(context, "Registrado correctamente", Toast.LENGTH_LONG).show()
                                        navController.popBackStack()
                                    } else {
                                        Toast.makeText(context, "No se pudo registrar!", Toast.LENGTH_LONG).show()
                                    }
                                })
                            }
                        ) {
                            Text("RANCHO FRIO")
                        }
                    }


                    //-------------------------------------------------------------------MARCACIONES
                    Box(
                        modifier = Modifier
                            .fillMaxWidth()
                            .padding(start = 20.dp, end = 20.dp, bottom = 15.dp, top = 10.dp)
                    )
                    {
                        Text("REGISTROS")
                    }
                    if(marcaciones.isNotEmpty()) {
                        marcaciones.forEach { marcacion ->
                            MarcacionInfo(marcacion, false)
                        }
                    } else {
                        Box(
                            modifier = Modifier.fillMaxWidth().padding(start = 20.dp, end = 20.dp, bottom = 15.dp, top = 10.dp),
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
                    if(restricciones.isNotEmpty()) {
                        restricciones.forEach { restriccion ->
                            RestriccionInfo(restriccion)
                        }
                    } else {
                        Box(
                            modifier = Modifier.fillMaxWidth().padding(start = 20.dp, end = 20.dp, bottom = 15.dp, top = 10.dp),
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
                                val empleadoNombre = listOfNotNull(empleado?.nombre, empleado?.apaterno, empleado?.amaterno).joinToString(" ")
                                val programacionId = programacion?.id ?: return@Button
                                val userId = userData?.id ?: return@Button
                                val userSiglas = userData.apodo ?: ""
                                val horario = horarioEncontrado

                                val nuevaMarcacion = MarcacionDetail(
                                    empleadoId = empleadoId,
                                    empleadoNombre = empleadoNombre,
                                    empleadoProgramacionId = programacionId,
                                    asocTipo = asocTipo,
                                    servicioTipoId = userData.orgServicioId,
                                    proveedorId = userData.orgId,
                                    sedeId = userData.sedeId,
                                    fecha = SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault()).format(Calendar.getInstance().time),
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
                                    if(result) {
                                        Toast.makeText(context, "Registrado correctamente", Toast.LENGTH_LONG).show()
                                        navController.popBackStack()
                                    } else {
                                        Toast.makeText(context, "No se pudo registrar!", Toast.LENGTH_LONG).show()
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
                    Box(modifier = Modifier.fillMaxWidth().padding(20.dp), contentAlignment = Alignment.Center) { Text("No se encontro el empleado", color = Color.Gray) }
                }
            }
        }
    )
}

fun agregarDias(fecha: String, dias: Int): String {
    val dateFormat = SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault())
    val fechaDate = dateFormat.parse(fecha)
    val calendar = Calendar.getInstance()
    calendar.time = fechaDate!!
    calendar.add(Calendar.DAY_OF_YEAR, dias)
    return dateFormat.format(calendar.time)
}

fun restarDias(fecha: String, dias: Int): String {
    val dateFormat = SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault())
    val fechaDate = dateFormat.parse(fecha)
    val calendar = Calendar.getInstance()
    calendar.time = fechaDate!!
    calendar.add(Calendar.DAY_OF_YEAR, -dias)
    return dateFormat.format(calendar.time)
}


fun estaInicio1(fechaInicio: String): Boolean {
    val dateFormat = SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault())
    val inicio = dateFormat.parse(fechaInicio)

    //obtenemos la fecha de hoy + 1 dia
    val calendar = Calendar.getInstance()
    calendar.add(Calendar.DAY_OF_YEAR, 1)//+1 dia
    //ponemos la hora en 00:00:00
    calendar.set(Calendar.HOUR_OF_DAY, 0)
    calendar.set(Calendar.MINUTE, 0)
    calendar.set(Calendar.SECOND, 0)
    calendar.set(Calendar.MILLISECOND, 0)
    val hoy = calendar.time

    return hoy == inicio
}

fun estaDentroDelRango(listaHoras: List<HorarioDetail>): Int {
    val formato = SimpleDateFormat("HH:mm:ss", Locale.getDefault())
    val ahora = Calendar.getInstance()
    val horaActual = formato.parse(formato.format(ahora.time))!!
    var encontrado = 0

    listaHoras.forEach { comida ->
        val inicio = formato.parse(comida.horaInicio)!!
        val fin = formato.parse(comida.horaFin)!!
        if(horaActual.after(inicio) && horaActual.before(fin)) {
            encontrado = comida.id
            return@forEach
        }
    }
    return encontrado
}

fun estaDentroDelRango2(diaMarcacion: String, arrayHoras: Array<String>): Boolean {
    val formatoEntrada = SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault())
    val formatoHora = SimpleDateFormat("HH:mm:ss", Locale.getDefault())

    // Extraer la hora de diaMarcacion
    val horaMarcacion = formatoEntrada.parse(diaMarcacion)?.let { fecha ->
        formatoHora.format(fecha) // Convertimos a "HH:mm:ss" (String)
    } ?: return false

    // Convertir las horas del array a Date para comparar
    val inicio = formatoHora.parse(arrayHoras.getOrNull(0) ?: return false) ?: return false
    val fin = formatoHora.parse(arrayHoras.getOrNull(1) ?: return false) ?: return false
    val horaMarcacionDate = formatoHora.parse(horaMarcacion) ?: return false

    // Comparar solo horas
    return horaMarcacionDate.after(inicio) && horaMarcacionDate.before(fin)
}
