package com.farmhouse.hcaylluapp.core.network

import com.farmhouse.hcaylluapp.models.MarcacionDetail
import com.farmhouse.hcaylluapp.models.UserDetail
import okhttp3.MultipartBody
import okhttp3.RequestBody
import okhttp3.ResponseBody
import retrofit2.Call
import retrofit2.http.Body
import retrofit2.http.GET
import retrofit2.http.Header
import retrofit2.http.Headers
import retrofit2.http.Multipart
import retrofit2.http.POST
import retrofit2.http.Part
import retrofit2.http.Query

interface ApiService {

    /**
     * ACCESO
     */

    data class LoginRequest(val email: String, val password: String, val device_name: String)

    @POST("api/v1/auth/login")
    fun login(@Body request: LoginRequest): Call<UserDetail>

    @GET("api/v1/auth/logout")
    fun logout(@Header("Authorization") token: String): Call<Void>

    /**
     * SINCRONIZAR
     */

    @GET("api/v1/sync/download")
    fun download(
        @Header("Authorization") authToken: String
    ): Call<ResponseBody>

    @GET("api/v1/reports/marcaciones/daily")
    fun downloadDailyReport(
        @Header("Authorization") authToken: String,
        @Query("format") format: String
    ): Call<ResponseBody>

    @POST("api/v1/sync/upload")
    fun upload(@Header("Authorization") token: String, @Body marcaciones: RequestBody): Call<ResponseBody>

    @Multipart
    @POST("api/v1/sync/upload/images")
    fun uploadImages(@Header("Authorization") token: String, @Part("marcaciones") marcaciones: RequestBody, @Part imagenes: List<MultipartBody.Part>): Call<ResponseBody>

}
