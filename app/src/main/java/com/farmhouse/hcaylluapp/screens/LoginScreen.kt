package com.farmhouse.hcaylluapp.screens

import android.Manifest
import android.content.pm.PackageManager
import android.util.Patterns
import android.widget.Toast
import androidx.compose.foundation.Image
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.size
import androidx.compose.material3.Text
import androidx.compose.foundation.text.KeyboardOptions
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.outlined.Email
import androidx.compose.material.icons.outlined.Lock
import androidx.compose.material.icons.outlined.Visibility
import androidx.compose.material.icons.outlined.VisibilityOff
import androidx.compose.material3.Button
import androidx.compose.material3.CircularProgressIndicator
import androidx.compose.material3.Icon
import androidx.compose.material3.IconButton
import androidx.compose.runtime.Composable
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.material3.TextField
import androidx.compose.material3.TextFieldDefaults
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.res.painterResource
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.input.KeyboardType
import androidx.compose.ui.text.input.PasswordVisualTransformation
import androidx.compose.ui.text.input.VisualTransformation
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import androidx.core.content.ContextCompat
import androidx.navigation.NavHostController
import com.farmhouse.hcaylluapp.R
import com.farmhouse.hcaylluapp.core.navigation.MainScreen
import com.farmhouse.hcaylluapp.viewmodels.DataStoreViewModel

@Composable
fun LoginScreen (navController: NavHostController, viewModel: DataStoreViewModel)
{
    val context = LocalContext.current

    var email by remember { mutableStateOf("") }
    var isValidEmail by remember { mutableStateOf(false) }

    var password by remember { mutableStateOf("") }
    var isValidPassword by remember { mutableStateOf(false) }
    var passwordVisible by remember { mutableStateOf(false) }

    var loading by remember { mutableStateOf(false) }
    var errorMessage by remember { mutableStateOf<String?>(null) }

    val permisos = ContextCompat.checkSelfPermission(
        context,
        Manifest.permission.ACCESS_NETWORK_STATE
    ) == PackageManager.PERMISSION_GRANTED

    Column (
        modifier = Modifier
            .fillMaxSize()
            .padding(horizontal = 40.dp, vertical = 20.dp),
        horizontalAlignment = Alignment.CenterHorizontally,
        verticalArrangement = Arrangement.Center
    )
    {
        if(loading) {
            CircularProgressIndicator()
        } else {
            Image(
                painter = painterResource(id = R.drawable.logo_principal),
                contentDescription = "Logo HCAyllu",
                Modifier.size(200.dp, 50.dp)
            )
            Spacer(modifier = Modifier.height(30.dp))
            Text("Bienvenido", fontWeight = FontWeight.Bold, fontSize = 25.sp)
            Spacer(modifier = Modifier.height(20.dp))
            //Correo
            RowEmail(
                email = email,
                emailChange = {
                    email = it
                    isValidEmail = Patterns.EMAIL_ADDRESS.matcher(email).matches()
                },
                isValidEmail
            )
            Spacer(modifier = Modifier.height(10.dp))
            //Contraseña
            RowPassword(
                password = password,
                passwordChange = {
                    password = it
                    isValidPassword = password.length >= 8
                },
                passwordVisible = passwordVisible,
                passwordVisibleChange = { passwordVisible = !passwordVisible },
                isValidPassword = isValidPassword
            )
            Spacer(modifier = Modifier.height(20.dp))
            //Boton login
            Button(
                modifier = Modifier.fillMaxWidth(),
                onClick = {
                    loading = true
                    errorMessage = null

                    viewModel.login(email, password) { success, error ->
                        loading = false

                        if (success) {
                            navController.popBackStack() //limpiar historial de navegacion
                            navController.navigate(MainScreen) //avegar hacia pagina principal
                        } else {
                            Toast.makeText(context, "Login failed: $error", Toast.LENGTH_SHORT).show()
                        }
                    }
                },
                enabled = isValidEmail && isValidPassword
            ) {
                Text("Ingresar", fontSize = 18.sp, fontWeight = FontWeight.Bold)
            }
            if(!permisos) {
                Text("No tienes acceso a internet")
            }
        }
    }
}

@Composable
fun RowEmail(
    email: String,
    emailChange: (String)->Unit,
    isValid: Boolean
) {
    TextField(
        value = email,
        onValueChange = emailChange,
        label = { Text("Correo ") },
        maxLines = 1,
        singleLine = true,
        keyboardOptions = KeyboardOptions(keyboardType = KeyboardType.Email),
        modifier = Modifier.fillMaxWidth(),
        leadingIcon = {
            Icon(imageVector = Icons.Outlined.Email, contentDescription = null)
        },
        colors = if(isValid) {
            TextFieldDefaults.colors(
                focusedIndicatorColor = Color(0xFF28A745),
                focusedLabelColor = Color(0xFF28A745)
            )
        } else {
            TextFieldDefaults.colors(
                focusedIndicatorColor = Color.Red,
                focusedLabelColor = Color.Red
            )
        }
    )
}

@Composable
fun RowPassword (
    password: String,
    passwordChange: (String)->Unit,
    passwordVisible: Boolean,
    passwordVisibleChange: ()->Unit,
    isValidPassword: Boolean
) {
    TextField(
        value = password,
        onValueChange = passwordChange,
        label = { Text("Contraseña ") },
        maxLines = 1,
        singleLine = true,
        keyboardOptions = KeyboardOptions(keyboardType = KeyboardType.Password),
        modifier = Modifier.fillMaxWidth(),
        leadingIcon = {
            Icon(imageVector = Icons.Outlined.Lock, contentDescription = null)
        },
        trailingIcon = {
            val image = if(passwordVisible) {
                Icons.Outlined.VisibilityOff
            } else {
                Icons.Outlined.Visibility
            }
            IconButton(
                onClick = passwordVisibleChange
            ) {
                Icon(imageVector = image, contentDescription = "Ver contraseña")
            }
        },
        visualTransformation = if(passwordVisible) {
            VisualTransformation.None
        } else {
            PasswordVisualTransformation()
        },
        colors = if(isValidPassword) {
            TextFieldDefaults.colors(
                focusedIndicatorColor = Color(0xFF28A745),
                focusedLabelColor = Color(0xFF28A745)
            )
        } else {
            TextFieldDefaults.colors(
                focusedIndicatorColor = Color.Red,
                focusedLabelColor = Color.Red
            )
        }
    )
}