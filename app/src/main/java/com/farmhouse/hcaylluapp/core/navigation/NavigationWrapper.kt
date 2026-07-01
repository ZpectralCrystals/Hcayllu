package com.farmhouse.hcaylluapp.core.navigation

import android.app.Application
import androidx.compose.runtime.Composable
import androidx.compose.runtime.remember
import androidx.compose.ui.platform.LocalContext
import androidx.lifecycle.viewmodel.compose.viewModel
import androidx.navigation.compose.NavHost
import androidx.navigation.compose.composable
import androidx.navigation.compose.rememberNavController
import androidx.navigation.toRoute
import com.farmhouse.hcaylluapp.core.data.DataStoreManager
import com.farmhouse.hcaylluapp.screens.AlimentacionScreen
import com.farmhouse.hcaylluapp.screens.AsistenciaScreen
import com.farmhouse.hcaylluapp.screens.HospedajeScreen
import com.farmhouse.hcaylluapp.screens.LavanderiaScreen
import com.farmhouse.hcaylluapp.screens.LoginScreen
import com.farmhouse.hcaylluapp.screens.MainScreen
import com.farmhouse.hcaylluapp.screens.SplashScreen
import com.farmhouse.hcaylluapp.screens.TransporteScreen
import com.farmhouse.hcaylluapp.viewmodels.DataStoreViewModel
import com.farmhouse.hcaylluapp.viewmodels.DataStoreViewModelFactory

/*
* Router de navegación
*/

@Composable
fun NavigationWrapper()
{
    //Navegacion
    val navController = rememberNavController()
    //Data store
    val context = LocalContext.current
    val repository = remember { DataStoreManager(context) }
    val sharedViewModel: DataStoreViewModel = viewModel(factory = DataStoreViewModelFactory(context.applicationContext as Application, repository))

    NavHost(navController = navController, startDestination = SplashScreen) {
        composable<SplashScreen> {
            SplashScreen(navController, sharedViewModel)
        }
        composable<LoginScreen> {
            LoginScreen(navController, sharedViewModel)
        }
        composable<MainScreen> {
            MainScreen(navController, sharedViewModel)
        }
        composable<AsistenciaScreen> {
            val args = it.toRoute<AsistenciaScreen>()
            AsistenciaScreen(navController, sharedViewModel, args.id)
        }
        composable<HospedajeScreen> {
            val args = it.toRoute<HospedajeScreen>()
            HospedajeScreen(navController, sharedViewModel, args.id)
        }
        composable<TransporteScreen> {
            val args = it.toRoute<TransporteScreen>()
            TransporteScreen(navController, sharedViewModel, args.id)
        }
        composable<AlimentacionScreen> {
            val args = it.toRoute<AlimentacionScreen>()
            AlimentacionScreen(navController, sharedViewModel, args.id)
        }
        composable<LavanderiaScreen> {
            val args = it.toRoute<LavanderiaScreen>()
            LavanderiaScreen(navController, sharedViewModel, args.id)
        }
    }
}