package com.farmhouse.hcaylluapp.core.network

import com.farmhouse.hcaylluapp.BuildConfig
import okhttp3.OkHttpClient
import retrofit2.Retrofit
import retrofit2.converter.gson.GsonConverterFactory
import java.util.concurrent.TimeUnit

object RetrofitHelper {

    private val BASE_URL = BuildConfig.BASE_URL

    //Interceptor
    private val client = OkHttpClient.Builder()
        .connectTimeout(120, TimeUnit.SECONDS) // Tiempo para establecer conexión
        .readTimeout(120, TimeUnit.SECONDS)    // Tiempo para esperar respuesta del servidor
        .writeTimeout(120, TimeUnit.SECONDS)   // Tiempo para enviar solicitud al servidor
        .addInterceptor { chain ->
            val request = chain.request().newBuilder()
                .addHeader("Accept", "application/json")
                .addHeader("Content-Type", "application/json")
                .build()
            chain.proceed(request)
        }
        .build()

    val api: ApiService by lazy {
        Retrofit.Builder()
            .baseUrl(BASE_URL)
            .addConverterFactory(GsonConverterFactory.create())
            .client(client)
            .build()
            .create(ApiService::class.java)
    }
}
