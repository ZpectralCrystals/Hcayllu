package com.farmhouse.hcaylluapp.screens

import androidx.compose.foundation.Image
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.size
import androidx.compose.foundation.layout.width
import androidx.compose.material3.CircularProgressIndicator
import androidx.compose.material3.Surface
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.collectAsState
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.res.painterResource
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.tooling.preview.Preview
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import androidx.navigation.NavHostController
import com.farmhouse.hcaylluapp.R
import com.farmhouse.hcaylluapp.core.navigation.LoginScreen
import com.farmhouse.hcaylluapp.core.navigation.MainScreen
import com.farmhouse.hcaylluapp.viewmodels.DataStoreViewModel

@Composable
fun SplashScreen (navController: NavHostController, viewModel: DataStoreViewModel)
{
    val isLoading = viewModel.isLoading.collectAsState().value
    val userData = viewModel.userDetail.collectAsState().value

    LaunchedEffect(isLoading, userData) {
        if (!isLoading) {
            navController.popBackStack() //limpiar historial de navegacion
            if (userData?.id != null && userData.id != 0) {
                navController.navigate(MainScreen) //avegar hacia pagina principal
            } else {
                navController.navigate(LoginScreen) // navegar hacia pagina login
            }
        }
    }
    //Mostrar mientras carga
    Splash()
}

@Composable
fun Splash()
{
    Surface(
        color = Color(0xFF3E4095),
        modifier = Modifier.fillMaxSize(),
    )
    {
        Column(
            modifier = Modifier.fillMaxSize(),
            horizontalAlignment = Alignment.CenterHorizontally,
            verticalArrangement = Arrangement.Center
        )
        {
            Image(
                painter = painterResource(id = R.drawable.logo_principal_white),
                contentDescription = "Logo HCAyllu",
                Modifier.size(200.dp, 50.dp)
            )
            Spacer(modifier = Modifier.height(30.dp))
            Row (
                verticalAlignment = Alignment.CenterVertically,
                horizontalArrangement = Arrangement.spacedBy(8.dp)
            )
            {
                CircularProgressIndicator(
                    modifier = Modifier.width(40.dp),
                    color = Color.White,
                    trackColor = Color(0xFF9596C5),
                )
                Text(
                    "Cargando...",
                    fontSize = 24.sp,
                    fontWeight = FontWeight.W500,
                    color = Color.White
                )
            }
        }
    }
}

@Preview(showBackground = true)
@Composable
fun SplashScreenPreview ()
{
    Splash()
}
