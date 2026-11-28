package org.aprengal.lendasnubeiras.data.api.resposta

import android.util.Patterns.EMAIL_ADDRESS
import org.json.JSONObject
import org.aprengal.lendasnubeiras.data.api.RutasApi
import org.aprengal.lendasnubeiras.data.axustes.Axustes.collerOpcion
import org.aprengal.lendasnubeiras.data.axustes.Opcion
import org.aprengal.lendasnubeiras.data.usuarios.Rol
import org.aprengal.lendasnubeiras.data.usuarios.SesionActual.xerarPegadaUsuario

/**
 * Representa a resposta da API á solicitude de validación dunha sesión de usuario
 * ([RutasApi.VALIDACION]).
 *
 * Contén os datos básicos do usuario devoltos pola API e permite determinar
 * o seu rol dentro do sistema a partir do enderezo de correo electrónico.
 *
 * Tamén xera unha cadea de información que combina o identificador do usuario
 * cunha pegada calculada a partir deste e do identificador do dispositivo.
 *
 * @property idUsuario Identificador único do usuario devolto pola API.
 * @property correo Enderezo de correo electrónico asociado ao usuario.
 * @property rol Rol asignado ao usuario. Será [Rol.MONITOR] se o enderezo
 * de correo electrónico non está baleiro e ten un formato válido; en caso
 * contrario, será [Rol.LECTOR].
 * @property info Cadea destinada a gardarse localmente que combina o identificador
 * do usuario e a súa pegada, calculada a partir deste e do identificador
 * do dispositivo. Estes datos permiten comprobar posteriormente que a
 * información da sesión almacenada localmente se corresponde co usuario
 * e co dispositivo asociados á sesión.
 */
class RespostaValidacionSesion( datos: JSONObject ) : RespostaApi( datos.optInt( "codigo" ) ) {

    val idUsuario: Long = datos.optLong( "id" )

    val correo: String = datos.optString( "correo" )

    val rol: Rol = if ( correo.isNotBlank() && EMAIL_ADDRESS.matcher( correo ).matches() ) Rol.MONITOR else Rol.LECTOR

    val info: String

    init {
        val dispositivo = collerOpcion( Opcion.IdDispositivo )
        val pegada = xerarPegadaUsuario( this.idUsuario, dispositivo )
        info = "${this.idUsuario}|$pegada"
    }

}