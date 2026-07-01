package com.farmhouse.hcaylluapp.core.navigation

import kotlinx.serialization.Serializable

/*
* Páginas disponibles para navegacion
*/

@Serializable
object SplashScreen

@Serializable
object LoginScreen

@Serializable
object MainScreen

@Serializable
data class AsistenciaScreen(val id: Int)

@Serializable
data class HospedajeScreen(val id: Int)

@Serializable
data class TransporteScreen(val id: Int)

@Serializable
data class AlimentacionScreen(val id: Int)

@Serializable
data class LavanderiaScreen(val id: Int)
