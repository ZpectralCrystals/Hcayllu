package com.farmhouse.hcaylluapp.components

import androidx.compose.foundation.background
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.size
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.outlined.AccessTime
import androidx.compose.material.icons.outlined.CalendarMonth
import androidx.compose.material.icons.outlined.Person
import androidx.compose.material3.Card
import androidx.compose.material3.CardDefaults
import androidx.compose.material3.Icon
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.tooling.preview.Preview
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import com.farmhouse.hcaylluapp.models.EmpleadoDetail
import com.farmhouse.hcaylluapp.models.ProgramacionDetail
import java.text.SimpleDateFormat
import java.util.Date
import java.util.Locale

@Composable
fun EmpleadoInfo(empleado: EmpleadoDetail, programacion: ProgramacionDetail?) {

    Card (
        colors = CardDefaults.cardColors(containerColor = MaterialTheme.colorScheme.primaryContainer),
        modifier = Modifier
            .fillMaxWidth()
            .padding(15.dp)
    ) {
        Column (
            modifier = Modifier.padding(15.dp)
        )
        {
            Row (verticalAlignment = Alignment.CenterVertically) {
                Box(
                    modifier = Modifier
                        .height(35.dp)
                        .width(35.dp)
                        .background(
                            color = MaterialTheme.colorScheme.primary,
                            shape = RoundedCornerShape(5.dp)
                        )
                        .padding(5.dp),
                    contentAlignment = Alignment.CenterStart
                ) {
                    Icon(imageVector = Icons.Outlined.Person, contentDescription = null, tint = Color.White )
                }
                Spacer(modifier = Modifier.width(10.dp))
                Column {
                    Row(
                        modifier = Modifier.fillMaxWidth(),
                        horizontalArrangement = Arrangement.SpaceBetween,
                        verticalAlignment = Alignment.CenterVertically
                    ) {
                        if(empleado.nroDocumento.isNotEmpty()) {
                            Text("${empleado.identidadDocumento}: ${empleado.nroDocumento}", fontSize = 12.sp, color = MaterialTheme.colorScheme.secondary, lineHeight = 12.sp)
                        }
                        if(empleado.guardia.isNotEmpty()) {
                            Text(empleado.guardia, fontSize = 12.sp, color = MaterialTheme.colorScheme.secondary, lineHeight = 12.sp)
                        }
                    }

                    if(empleado.asocTipo == 0) {
                        Text("${empleado.nombre} ${empleado.apaterno} ${empleado.amaterno}", fontSize = 14.sp, lineHeight = 14.sp)
                    } else {
                        Text(empleado.nombre, fontSize = 14.sp, lineHeight = 14.sp)
                    }
                }
            }
            Spacer(modifier = Modifier.height(10.dp))
            Row (
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.SpaceBetween,
                verticalAlignment = Alignment.CenterVertically
            )
            {
                if(programacion != null) {
                    Row(
                        verticalAlignment = Alignment.CenterVertically
                    )
                    {
                        Icon(
                            imageVector = Icons.Outlined.CalendarMonth,
                            contentDescription = null,
                            tint = Color(0xFF008000),
                            modifier = Modifier.size(20.dp)
                        )
                        Spacer(modifier = Modifier.width(5.dp))
                        Text(
                            "${formatoSoloFecha(programacion.fechaInicio)} - ${formatoSoloFecha(programacion.fechaFin) }",
                            fontSize = 14.sp,
                            color = Color(0xFF008000)
                        )
                    }
                } else {
                    Text(
                        "SIN PROGRAMACIÓN",
                        fontSize = 14.sp,
                        color = Color.Gray
                    )
                }
                Row (
                    verticalAlignment = Alignment.CenterVertically
                )
                {
                    Icon(imageVector = Icons.Outlined.AccessTime, contentDescription = null, tint = Color(0xFF008000), modifier = Modifier.size(20.dp))
                    Spacer(modifier = Modifier.width(5.dp))
                    Text(
                        text = empleado.turno,
                        fontSize = 14.sp,
                        color = Color(0xFF008000)
                    )
                }
            }
            if(programacion != null) {
                if (programacion.servicios.isNotEmpty()) {
                    Spacer(modifier = Modifier.height(5.dp))
                    Text(
                        text = "SERVICIOS: ${getServicios(programacion.servicios)}",
                        fontSize = 12.sp,
                        color = MaterialTheme.colorScheme.secondary
                    )
                }
            }
        }
    }
}

fun formatoSoloFecha(fecha: String) : String
{
    // Formato de entrada y salida
    val inputFormat = SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault())
    val outputFormat = SimpleDateFormat("dd/MM/yyyy", Locale.getDefault())
    val date: Date? = inputFormat.parse(fecha)
    return outputFormat.format(date!!)
}

@Preview(showBackground = true)
@Composable
fun EmpleadoInfoPreview() {
    val demoItem = EmpleadoDetail(
        id = 1,
        codigo = "123456",
        asocTipo = 0,
        nroDocumento = "",
        nombre = "Juan",
        apaterno = "Perez",
        amaterno = "Aguilar",
        identidadDocumento = "DNI",
        area = "Area 1",
        categoria = "Categoria 1",
        cargo = "Cargo 1",
        turno = "TURNO NOCHE",
        guardia = "asdasdasd"
    )

    val demoItem2 = ProgramacionDetail(
        id = 1,
        empleadoId = 1,
        fechaInicio = "2023-01-01 08:00:00",
        fechaFin = "2023-01-03 17:00:00",
        servicios = "[1,2,3]"
    )
    EmpleadoInfo(demoItem, demoItem2)
}

fun getServicios(input: String): String {
    val mapaValores = mapOf(1 to "HS", 2 to "AL", 3 to "TR", 4 to "LV")

    return input
        .removeSurrounding("[", "]") // Elimina los corchetes
        .split(",") // Divide la cadena por comas
        .mapNotNull { it.trim().toIntOrNull()?.let { num -> mapaValores[num] } } // Mapea los valores
        .joinToString(", ") // Une los valores con ", "
}