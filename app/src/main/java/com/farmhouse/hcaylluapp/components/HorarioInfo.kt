package com.farmhouse.hcaylluapp.components

import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.padding
import androidx.compose.material3.Card
import androidx.compose.material3.CardDefaults
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.tooling.preview.Preview
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import com.farmhouse.hcaylluapp.models.HorarioDetail

@Composable
fun HorarioInfo(horarios: List<HorarioDetail>)
{
    Card (
        colors = CardDefaults.cardColors(containerColor = MaterialTheme.colorScheme.tertiaryContainer),
        modifier = Modifier
            .fillMaxWidth()
            .padding(start = 15.dp, end = 15.dp, bottom = 15.dp)
    ) {
        val grupos = horarios.chunked(2)

        Column (
            modifier = Modifier.padding(10.dp),
        ) {
            Text("HORARIOS (24h):", fontSize = 14.sp)
            grupos.forEach { grupo ->
                Spacer(modifier = Modifier.height(2.dp))
                Row(
                    verticalAlignment = Alignment.CenterVertically
                ) {
                    grupo.forEach {
                        HorarioItem(it.abreviatura, it.horaInicio, it.horaFin)
                    }
                }

            }
        }
    }
}

@Composable
fun HorarioItem(a:String, i: String, f: String) {
    Box (
        modifier = Modifier.padding(end = 9.dp),
        contentAlignment = Alignment.Center
    )
    {
        Text(text = "${a}: ${i.substring(0,5)} - ${f.substring(0,5)}", fontSize = 14.sp )
    }
}

@Preview(showBackground = true)
@Composable
fun HorarioInfoPreview() {
    val horarios = emptyList<HorarioDetail>()
    HorarioInfo(horarios)
}