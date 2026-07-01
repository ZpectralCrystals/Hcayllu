package com.farmhouse.hcaylluapp.core.data

import android.content.Context
import androidx.datastore.core.DataStore
import androidx.datastore.preferences.core.Preferences
import androidx.datastore.preferences.core.edit
import androidx.datastore.preferences.core.intPreferencesKey
import androidx.datastore.preferences.core.stringPreferencesKey
import androidx.datastore.preferences.preferencesDataStore
import com.farmhouse.hcaylluapp.models.UserDetail
import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.map

const val USER_DATASTORE = "user_data"
val Context.preferenceDataStore : DataStore<Preferences> by preferencesDataStore(name = USER_DATASTORE)

class DataStoreManager(private val context: Context) {

    companion object {
        val ID = intPreferencesKey("ID")
        val USERTIPOID = intPreferencesKey("USERTIPOID")
        val NOMBRE = stringPreferencesKey("NOMBRE")
        val IDENTIDADTIPO = stringPreferencesKey("IDENTIDADTIPO")
        val NUMERODOCUMENTO = stringPreferencesKey("NUMERODOCUMENTO")
        val APODO = stringPreferencesKey("APODO")
        val ROLAPP = stringPreferencesKey("ROLAPP")
        val ORGID = intPreferencesKey("ORGID")
        val ORGSERVICIOID = intPreferencesKey("ORGSERVICIOID")
        val ORGSERVICIONOMBRE = stringPreferencesKey("ORGSERVICIONOMBRE")
        val ORGNOMBRE = stringPreferencesKey("ORGNOMBRE")
        val SEDEID = intPreferencesKey("SEDEID")
        val SEDENOMBRE = stringPreferencesKey("SEDENOMBRE")
        val EMAIL = stringPreferencesKey("EMAIL")
        val TOKEN = stringPreferencesKey("TOKEN")
        val TOKENTYPE = stringPreferencesKey("TOKENTYPE")
        val APPVERSION = stringPreferencesKey("APPVERSION")
    }

    suspend fun saveToDataStore(user: UserDetail) {
        context.preferenceDataStore.edit {
            it[ID] = user.id
            it[USERTIPOID] = user.userTipoId
            it[NOMBRE] = user.nombre
            it[IDENTIDADTIPO] = user.identidadTipo
            it[NUMERODOCUMENTO] = user.numeroDocumento
            it[APODO] = user.apodo
            it[ROLAPP] = user.rolApp
            it[ORGID] = user.orgId
            it[ORGSERVICIOID] = user.orgServicioId
            it[ORGSERVICIONOMBRE] = user.orgServicioNombre
            it[ORGNOMBRE] = user.orgNombre
            it[SEDEID] = user.sedeId
            it[SEDENOMBRE] = user.sedeNombre
            it[EMAIL] = user.email
            it[TOKEN] = user.token
            it[TOKENTYPE] = user.tokenType
            it[APPVERSION] = user.appVersion
        }
    }

    val currentDataStoreFlow: Flow<UserDetail> = context.preferenceDataStore.data.map { pref ->
        UserDetail(
            id = pref[ID] ?: 0,
            userTipoId = pref[USERTIPOID] ?: 0,
            nombre = pref[NOMBRE] ?: "",
            identidadTipo = pref[IDENTIDADTIPO] ?: "",
            numeroDocumento = pref[NUMERODOCUMENTO] ?: "",
            apodo = pref[APODO] ?: "",
            rolApp = pref[ROLAPP] ?: "",
            orgId = pref[ORGID] ?: 0,
            orgServicioId = pref[ORGSERVICIOID] ?: 0,
            orgServicioNombre = pref[ORGSERVICIONOMBRE] ?: "",
            orgNombre = pref[ORGNOMBRE] ?: "",
            sedeId = pref[SEDEID] ?: 0,
            sedeNombre = pref[SEDENOMBRE] ?: "",
            email = pref[EMAIL] ?: "",
            token = pref[TOKEN] ?: "",
            tokenType = pref[TOKENTYPE] ?: "",
            appVersion = pref[APPVERSION] ?: ""
        )
    }

    fun getFromDataStore() = context.preferenceDataStore.data.map {
        UserDetail(
            id = it[ID] ?: 0,
            userTipoId = it[USERTIPOID] ?: 0,
            nombre = it[NOMBRE] ?: "",
            identidadTipo = it[IDENTIDADTIPO] ?: "",
            numeroDocumento = it[NUMERODOCUMENTO] ?: "",
            apodo = it[APODO] ?: "",
            rolApp = it[ROLAPP] ?: "",
            orgId = it[ORGID] ?: 0,
            orgServicioId = it[ORGSERVICIOID] ?: 0,
            orgServicioNombre = it[ORGSERVICIONOMBRE] ?: "",
            orgNombre = it[ORGNOMBRE] ?: "",
            sedeId = it[SEDEID] ?: 0,
            sedeNombre = it[SEDENOMBRE] ?: "",
            email = it[EMAIL] ?: "",
            token = it[TOKEN] ?: "",
            tokenType = it[TOKENTYPE] ?: "",
            appVersion = it[APPVERSION] ?: ""
        )
    }

    suspend fun clearDataStore() = context.preferenceDataStore.edit {
        it.clear()
    }

}