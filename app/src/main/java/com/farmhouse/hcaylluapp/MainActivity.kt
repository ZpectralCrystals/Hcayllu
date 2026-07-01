package com.farmhouse.hcaylluapp

import android.os.Bundle
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.activity.enableEdgeToEdge
import androidx.core.splashscreen.SplashScreen.Companion.installSplashScreen
import com.farmhouse.hcaylluapp.core.navigation.NavigationWrapper
import com.farmhouse.hcaylluapp.ui.theme.HCAylluAppTheme

class MainActivity : ComponentActivity() {
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        installSplashScreen()
        enableEdgeToEdge()
        setContent {
            HCAylluAppTheme {
                //Manejador de navegacion entre pantallas (screens)
                NavigationWrapper()
            }
        }
    }
}
