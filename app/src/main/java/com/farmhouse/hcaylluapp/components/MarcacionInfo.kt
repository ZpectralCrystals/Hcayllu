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
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.outlined.HideImage
import androidx.compose.material.icons.outlined.Image
import androidx.compose.material.icons.outlined.QrCode
import androidx.compose.material3.Card
import androidx.compose.material3.Icon
import androidx.compose.material3.LocalContentColor
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.style.TextAlign
import androidx.compose.ui.tooling.preview.Preview
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import com.farmhouse.hcaylluapp.models.MarcacionDetail
import java.text.SimpleDateFormat
import java.util.Date
import java.util.Locale

@Composable
fun MarcacionInfo(item: MarcacionDetail, showEmpleado: Boolean = false) {

    // Formato de entrada y salida
    val inputFormat = SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault())
    val outputFormat = SimpleDateFormat("dd/MM/yyyy HH:mm", Locale.getDefault())
    val date: Date? = inputFormat.parse(item.fecha)

    Card(
        modifier = Modifier
            .fillMaxWidth()
            .padding(start = 15.dp, end = 15.dp, bottom = 15.dp)
    ) {
        Column (
            modifier = Modifier.padding(10.dp),
        ){
            if(showEmpleado) {
                Text(item.empleadoNombre, fontSize = 14.sp, lineHeight = 14.sp, fontWeight = FontWeight.W600)
            }
            Row (
                verticalAlignment = Alignment.CenterVertically,
            )
            {

                Icon(
                    imageVector = Icons.Outlined.QrCode,
                    contentDescription = null,
                    tint = if (item.sync == 1) Color(0xFF458447) else LocalContentColor.current // verde si sync = true
                )
                Spacer(modifier = Modifier.width(10.dp))
                Text("${outputFormat.format(date!!)} h", fontSize = 16.sp, lineHeight = 16.sp, modifier = Modifier.weight(1f))
                Box(
                    modifier = Modifier
                        .height(30.dp)
                        .width(30.dp)
                        .background(
                            color = Color.LightGray,
                            shape = RoundedCornerShape(5.dp)
                        )
                        .padding(5.dp),
                    contentAlignment = Alignment.CenterStart,
                ) {
                    Text(item.userSiglas, fontSize = 12.sp, fontWeight = FontWeight.W600, color = Color.DarkGray, textAlign = TextAlign.Center, modifier = Modifier.align(
                        Alignment.Center))
                }
            }
            if(item.observaciones != "") {
                Text(item.observaciones, modifier = Modifier.padding(top = 10.dp))
            }
            if(item.servicioTipoId == 4) {
                Row (
                    modifier = Modifier.padding(top = 10.dp).fillMaxWidth(),
                    verticalAlignment = Alignment.CenterVertically,
                    horizontalArrangement = Arrangement.SpaceBetween
                ) {
                    if(item.imagenReferencial != "") {
                        Icon( imageVector = Icons.Outlined.Image, contentDescription = null, tint = Color(0xFF008000))
                    } else {
                        Icon( imageVector = Icons.Outlined.HideImage, contentDescription = null)
                    }
                    Text("PESAJE: ${item.valorReferencia.toString()}", color = Color(0xFF008000), fontSize = 16.sp, lineHeight = 16.sp, fontWeight = FontWeight.W600)
                }
            }
        }
    }
}

@Preview(showBackground = true)
@Composable
fun MarcacionInfoPreview()
{
    val demoItem = MarcacionDetail(
        id = 1,
        empleadoId = 1,
        empleadoNombre = "JUAN PERES AGUILAR",
        empleadoProgramacionId = 1,
        asocTipo = 1,
        servicioTipoId = 4,
        proveedorId = 1,
        sedeId = 1,
        fecha = "2023-01-01 12:15:00",
        valorReferencia = 100.0,
        observaciones = "asdasdasd",
        imagenReferencial = "sdsd",
        userId = 1,
        userSiglas = "GG",
        estado = 1,
        sync = 0
    )

    MarcacionInfo(demoItem, false)
}