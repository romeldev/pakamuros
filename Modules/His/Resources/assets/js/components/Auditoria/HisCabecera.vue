<template>
    <v-row class="ma-1">

        <!-- De la Institución Prestadora de Servicios de Salud (IPRESS) -->
        <v-col cols="12">
            <v-card outlined>
                <v-card-subtitle>
                    <b>DATOS DE LA CITA</b>
                </v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <v-col cols="12" md="6">
                            <v-text-field dense outlined
                                label="Establecimiento"
                                v-model="form?.Establecimiento.Nombre"
                                hide-details="auto"
                                :error="form.errors.has('IpressRenaes')"
                                :error-messages="form.errors.get('IpressRenaes')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-text-field dense outlined
                                type="datetime-local"
                                label="Fecha Atencion"
                                v-model="form.FechaAtencion"
                                hide-details="auto"
                                :error="form.errors.has('FechaAtencion')"
                                :error-messages="form.errors.get('FechaAtencion')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-text-field dense outlined
                                label="Numero Afiliación"
                                v-model="form.Numeroafiliacion"
                                hide-details="auto"
                                :error="form.errors.has('Numeroafiliacion')"
                                :error-messages="form.errors.get('Numeroafiliacion')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" md="2">
                            <v-text-field dense outlined
                                label="Edad"
                                v-model="form.Edad"
                                hide-details="auto"
                                :error="form.errors.has('Edad')"
                                :error-messages="form.errors.get('Edad')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" md="2">
                            <v-select dense outlined
                                label="Tipo Edad"
                                :items="meta.tiposEdad"
                                v-model="form.IdEdad"
                                hide-details="auto"
                                :error="form.errors.has('IdEdad')"
                                :error-messages="form.errors.get('IdEdad')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>

                        <v-col cols="12" md="2">
                            <v-select dense outlined
                                label="Financiador"
                                :items="meta.financiadores"
                                v-model="form.IdFinanciador"
                                hide-details="auto"
                                :error="form.errors.has('IdFinanciador')"
                                :error-messages="form.errors.get('IdFinanciador')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-select dense outlined
                                label="Condición Estab"
                                :items="meta.condiciones"
                                v-model="form.IdTipoCondicionALEstab"
                                hide-details="auto"
                                :error="form.errors.has('IdTipoCondicionALEstab')"
                                :error-messages="form.errors.get('IdTipoCondicionALEstab')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-select dense outlined
                                label="Condición Serv."
                                :items="meta.condiciones"
                                v-model="form.IdTipoCondicionAlServicio"
                                hide-details="auto"
                                :error="form.errors.has('IdTipoCondicionAlServicio')"
                                :error-messages="form.errors.get('IdTipoCondicionAlServicio')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>

                        <!--v-col cols="12" md="2"--><!-- no obligatorio-->
                            <!--v-text-field dense outlined
                                type="date"
                                label="Fecha última regla"
                                v-model="form.FechaAtencion"
                                hide-details="auto"
                                :error="form.errors.has('FechaAtencion')"
                                :error-messages="form.errors.get('FechaAtencion')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col-->

                        <!--v-col cols="12" md="3">< no obligatorio>
                            <v-select dense outlined
                                label="Condición Gestante"
                                v-model="form.FechaAtencion"
                                hide-details="auto"
                                :error="form.errors.has('FechaAtencion')"
                                :error-messages="form.errors.get('FechaAtencion')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col-->
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>

        <!-- Datos del asegurado -->
        <v-col cols="12" md="12">
            <v-card outlined>
                <v-card-subtitle>
                    <b>DATOS DEL PACIENTE</b>
                </v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <v-col cols="12" sm="3">
                            <v-select dense outlined
                                :items="meta.tiposDocumento"
                                label="Tipo Doc."
                                v-model="form.IdTipoDoc"
                                hide-details="auto"
                                :error="form.errors.has('IdTipoDoc')"
                                :error-messages="form.errors.get('IdTipoDoc')"
                                :readonly="readonly"
                                @change="changeTipoDoc"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="3">
                            <v-text-field dense outlined
                                label="N° Documento"
                                v-model="form.NroDocumento"
                                hide-details="auto"
                                :error="form.errors.has('NroDocumento')"
                                :error-messages="form.errors.get('NroDocumento')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="3">
                            <v-text-field dense outlined
                                label="N° Historia"
                                v-model="form.NroArchivo"
                                hide-details="auto"
                                :error="form.errors.has('NroArchivo')"
                                :error-messages="form.errors.get('NroArchivo')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="3">
                            <v-select dense outlined
                                :items="meta.tiposSexo"
                                label="Sexo"
                                v-model="form.IdSexo"
                                hide-details="auto"
                                :error="form.errors.has('IdSexo')"
                                :error-messages="form.errors.get('IdSexo')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>

                         <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="Apellidos y Nombres"
                                v-model="form.Paciente"
                                hide-details="auto"
                                :error="form.errors.has('Paciente')"
                                :error-messages="form.errors.get('Paciente')"
                                readonly
                            ></v-text-field>
                        </v-col>

                        <v-col cols="12" sm="3">
                            <v-select dense outlined
                                :items="meta.etnias"
                                label="Etnia"
                                v-model="form.IdEtnia"
                                hide-details="auto"
                                :error="form.errors.has('IdEtnia')"
                                :error-messages="form.errors.get('IdEtnia')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>

                        <v-col cols="12" sm="3">
                            <v-text-field dense outlined
                                type="date"
                                label="F.Nacimiento"
                                v-model="form.FechaNacimiento"
                                hide-details="auto"
                                :error="form.errors.has('FechaNacimiento')"
                                :error-messages="form.errors.get('FechaNacimiento')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="3">
                            <v-select dense outlined
                                :items="meta.paises"
                                label="Pais"
                                v-model="form.IdPais"
                                hide-details="auto"
                                :error="form.errors.has('IdPais')"
                                :error-messages="form.errors.get('IdPais')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>

                        <v-col cols="12" md="9">
                            <v-text-field dense outlined
                                label="Establecimiento"
                                v-model="form?.Establecimiento.Nombre"
                                hide-details="auto"
                                :error="form.errors.has('IpressRenaes')"
                                :error-messages="form.errors.get('IpressRenaes')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>

                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>
        <!-- PERSONAL QUE ATIENDE -->
        <v-col cols="12" sm="6">
            <v-card outlined>
                <v-card-subtitle>
                    <b>PERSONAL QUE ATIENDE</b>
                </v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <v-col cols="12" sm="4">
                            <v-select dense outlined
                                :items="meta.tiposDocumentos"
                                label="Tipo Doc."
                                v-model="form.IdTipoDocumento"
                                hide-details="auto"
                                :error="form.errors.has('IdTipoDocumento')"
                                :error-messages="form.errors.get('IdTipoDocumento')"
                                :readonly="readonly"
                                @change="changeTipoDoc"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="N° Documento"
                                v-model="form.NumeroDocumento"
                                hide-details="auto"
                                :error="form.errors.has('NumeroDocumento')"
                                :error-messages="form.errors.get('NumeroDocumento')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="N° Historia"
                                v-model="form.NumeroHistoria"
                                hide-details="auto"
                                :error="form.errors.has('NumeroHistoria')"
                                :error-messages="form.errors.get('NumeroHistoria')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-select dense outlined
                                :items="meta.sexos"
                                label="Sexo"
                                v-model="form.IdSexo"
                                hide-details="auto"
                                :error="form.errors.has('IdSexo')"
                                :error-messages="form.errors.get('IdSexo')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>

                        <v-col cols="12" sm="8">
                            <v-text-field dense outlined
                                label="Apellidos y Nombres"
                                v-model="form.ApellidosNombres"
                                hide-details="auto"
                                :error="form.errors.has('PrimerNombre')"
                                :error-messages="form.errors.get('PrimerNombre')"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                type="date"
                                label="F.Nacimiento"
                                v-model="form.FechaNacimiento"
                                hide-details="auto"
                                :error="form.errors.has('FechaNacimiento')"
                                :error-messages="form.errors.get('FechaNacimiento')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>

                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.etnias"
                                label="Etnia"
                                v-model="form.IdEtnia"
                                hide-details="auto"
                                :error="form.errors.has('IdEtnia')"
                                :error-messages="form.errors.get('IdEtnia')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.etnias"
                                label="País"
                                v-model="form.IdEtnia"
                                hide-details="auto"
                                :error="form.errors.has('IdEtnia')"
                                :error-messages="form.errors.get('IdEtnia')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.etnias"
                                label="Profesión"
                                v-model="form.IdEtnia"
                                hide-details="auto"
                                :error="form.errors.has('IdEtnia')"
                                :error-messages="form.errors.get('IdEtnia')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.etnias"
                                label="Condición"
                                v-model="form.IdEtnia"
                                hide-details="auto"
                                :error="form.errors.has('IdEtnia')"
                                :error-messages="form.errors.get('IdEtnia')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>

         <!-- PERSONAL QUE REGISTRA -->
         <v-col cols="12" sm="6">
            <v-card outlined>
                <v-card-subtitle>
                    <b>PERSONAL QUE REGISTRA</b>
                </v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <v-col cols="12" sm="4">
                            <v-select dense outlined
                                :items="meta.tiposDocumentos"
                                label="Tipo Doc."
                                v-model="form.IdTipoDocumento"
                                hide-details="auto"
                                :error="form.errors.has('IdTipoDocumento')"
                                :error-messages="form.errors.get('IdTipoDocumento')"
                                :readonly="readonly"
                                @change="changeTipoDoc"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="N° Documento"
                                v-model="form.NumeroDocumento"
                                hide-details="auto"
                                :error="form.errors.has('NumeroDocumento')"
                                :error-messages="form.errors.get('NumeroDocumento')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="N° Historia"
                                v-model="form.NumeroHistoria"
                                hide-details="auto"
                                :error="form.errors.has('NumeroHistoria')"
                                :error-messages="form.errors.get('NumeroHistoria')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-select dense outlined
                                :items="meta.sexos"
                                label="Sexo"
                                v-model="form.IdSexo"
                                hide-details="auto"
                                :error="form.errors.has('IdSexo')"
                                :error-messages="form.errors.get('IdSexo')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>

                         <v-col cols="12" sm="8">
                            <v-text-field dense outlined
                                label="Apellidos y Nombres"
                                v-model="form.ApellidosNombres"
                                hide-details="auto"
                                :error="form.errors.has('PrimerNombre')"
                                :error-messages="form.errors.get('PrimerNombre')"
                                readonly
                            ></v-text-field>
                        </v-col>

                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                type="date"
                                label="F.Nacimiento"
                                v-model="form.FechaNacimiento"
                                hide-details="auto"
                                :error="form.errors.has('FechaNacimiento')"
                                :error-messages="form.errors.get('FechaNacimiento')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>

                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.etnias"
                                label="Etnia"
                                v-model="form.IdEtnia"
                                hide-details="auto"
                                :error="form.errors.has('IdEtnia')"
                                :error-messages="form.errors.get('IdEtnia')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.etnias"
                                label="País"
                                v-model="form.IdEtnia"
                                hide-details="auto"
                                :error="form.errors.has('IdEtnia')"
                                :error-messages="form.errors.get('IdEtnia')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.etnias"
                                label="Profesión"
                                v-model="form.IdEtnia"
                                hide-details="auto"
                                :error="form.errors.has('IdEtnia')"
                                :error-messages="form.errors.get('IdEtnia')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.etnias"
                                label="Condición"
                                v-model="form.IdEtnia"
                                hide-details="auto"
                                :error="form.errors.has('IdEtnia')"
                                :error-messages="form.errors.get('IdEtnia')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>


        <BuscarEstablecimiento ref="BuscarEstablecimiento" @click:select="handleBuscarEstablecimiento"/>
    </v-row>
</template>

<script>

import HisResponsable from './HisResponsable.vue'

export default {
    props: {
        form: { type: Object },
        meta: { type: Object },
        readonly: { type: Boolean, default: false },
    },

    components: {
        HisResponsable,
    },

    data() {
        return {
        }
    },

    mounted(){
        console.log('form::'+JSON.stringify(this.form.Establecimiento))
        
    },

    computed: {
        _ApellidosNombres() {
            if(this.form.PrimerNombre){
                return `${this.form.ApellidoPaterno} ${this.form.ApellidoMaterno} ${this.form.PrimerNombre} ${this.form.OtrosNombres}`
            }
            return null
        },

        _Ipress() {
            if(this.form.IpressRenaes){
                return `${this.form.IpressRenaes} - ${this.form.IpressNombre}`
            }
            return null
        },

        _Afiliacion() {
            if(this.form.AfiliacionDisa){
                return `${this.form.AfiliacionDisa} - ${this.form.AfiliacionTipoFormato} - ${this.form.AfiliacionNroFormato}`
            }
            return null
        }
    },

    methods: {

        changeTipoDoc() {
            if(this.form.IdTipoDocumento===2) {
                this.form.NumeroDocumento = null
            }
        },
        
        openBuscarEstablecimiento() {
            this.$refs.BuscarEstablecimiento.openForm()
        },

        handleBuscarEstablecimiento({item}){
            // console.log('handleBuscarEstablecimiento', data)
            this.form.DestinoRefRenaes = item.Codigo
            this.form.DestinoRef = `${item.Codigo} - ${item.Nombre}`
        },


        handleBuscadorIPRESS(data){
            // console.log('handleBuscadorIPRESS', data)
            this.form.OrigenRefRenaes = data.Codigo
            this.form.OrigenRef = `${data.Codigo} - ${data.Nombre}`
        },

        handleBuscadorIPRESSDestino(data){
            console.log('handleBuscadorIPRESSDestino', data)
            this.form.DestinoRefRenaes = data.Codigo
            this.form.DestinoRef = `${data.Codigo} - ${data.Nombre}`
        },

        changeModalidadAtencion() {
            if( [2,3,6].includes(this.form.IdModalidadAtencion) ){

            }
        }
    }
}
</script>

<style>

</style>
