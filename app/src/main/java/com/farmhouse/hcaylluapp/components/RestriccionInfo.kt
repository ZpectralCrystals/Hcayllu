package com.farmhouse.hcaylluapp.components

import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.padding
import androidx.compose.material3.Card
import androidx.compose.material3.CardDefaults
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.tooling.preview.Preview
import androidx.compose.ui.unit.dp

@Composable
fun RestriccionInfo(restriccion: String) {
    Card(
        colors = CardDefaults.cardColors(containerColor = Color(0xFFCB1E14), contentColor = Color(0xFFFFFFFF)
        ),
        modifier = Modifier
            .fillMaxWidth()
            .padding(start = 15.dp, end = 15.dp, bottom = 15.dp)
    ) {
        Box(modifier = Modifier.padding(vertical = 10.dp, horizontal = 15.dp))
        {
            Text(restriccion)
        }
    }
}

@Preview(showBackground = true)
@Composable
fun RestriccionInfoPreview() {
    RestriccionInfo("Fuera de horario sadas asd asdasdasdsa asdasdas asdasdasd")
}