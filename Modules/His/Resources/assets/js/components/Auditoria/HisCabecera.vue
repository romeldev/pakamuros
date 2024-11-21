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
                                v-model="form.Establecimiento"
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
                                v-model="form.FechaIngreso"
                                hide-details="auto"
                                :error="form.errors.has('FechaIngreso')"
                                :error-messages="form.errors.get('FechaIngreso')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-text-field dense outlined
                                label="Numero Afiliación"
                                v-model="form.NumeroAfiliacion"
                                hide-details="auto"
                                :error="form.errors.has('NumeroAfiliacion')"
                                :error-messages="form.errors.get('NumeroAfiliacion')"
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
                                v-model="form.IdFinanciamiento"
                                hide-details="auto"
                                :error="form.errors.has('IdFinanciamiento')"
                                :error-messages="form.errors.get('IdFinanciamiento')"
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
                                v-model="form.Establecimiento"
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
                        <v-col cols="12" sm="8">
                            <BuscadorMedico @selected="selectedAtiende" ref="buscadorMedico" :medico="dataAtiende" />
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-select dense outlined
                                :items="meta.tiposSexo"
                                label="Sexo"
                                v-model="form.PersonalAtiende.IdSexo"
                                hide-details="auto"
                                :error="form.errors.has('PersonalAtiende.IdSexo')"
                                :error-messages="form.errors.get('PersonalAtiende.IdSexo')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.tiposDocumento"
                                label="Tipo Doc."
                                v-model="form.PersonalAtiende.IdTipoDocumento"
                                hide-details="auto"
                                :error="form.errors.has('PersonalAtiende.IdTipoDocumento')"
                                :error-messages="form.errors.get('PersonalAtiende.IdTipoDocumento')"
                                :readonly="readonly"
                                @change="changeTipoDoc"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="N° Documento"
                                v-model="form.PersonalAtiende.NumeroDocumento"
                                hide-details="auto"
                                :error="form.errors.has('PersonalAtiende.NumeroDocumento')"
                                :error-messages="form.errors.get('PersonalAtiende.NumeroDocumento')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>                       
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                type="date"
                                label="F.Nacimiento"
                                v-model="form.PersonalAtiende.FechaNacimiento"
                                hide-details="auto"
                                :error="form.errors.has('PersonalAtiende.FechaNacimiento')"
                                :error-messages="form.errors.get('PersonalAtiende.FechaNacimiento')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.paises"
                                label="País"
                                v-model="form.PersonalAtiende.IdPais"
                                hide-details="auto"
                                :error="form.errors.has('PersonalAtiende.IdPais')"
                                :error-messages="form.errors.get('PersonalAtiende.IdPais')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.tiposEmpleado"
                                label="Profesión"
                                v-model="form.PersonalAtiende.IdTipoEmpleado"
                                hide-details="auto"
                                :error="form.errors.has('PersonalAtiende.IdTipoEmpleado')"
                                :error-messages="form.errors.get('PersonalAtiende.IdTipoEmpleado')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.condicionesTrabajo"
                                label="Condición"
                                v-model="form.PersonalAtiende.IdCondicion"
                                hide-details="auto"
                                :error="form.errors.has('PersonalAtiende.IdCondicion')"
                                :error-messages="form.errors.get('PersonalAtiende.IdCondicion')"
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
                        <v-col cols="12" sm="8">
                            <BuscadorEmpleado ref="BuscadorEmpleado" @selected="selectedRegistra" :empleado="dataRegistra"/>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-select dense outlined
                                :items="meta.tiposSexo"
                                label="Sexo"
                                v-model="form.PersonalRegistra.IdSexo"
                                hide-details="auto"
                                :error="form.errors.has('PersonalRegistra.IdSexo')"
                                :error-messages="form.errors.get('PersonalRegistra.IdSexo')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.tiposDocumento"
                                label="Tipo Doc."
                                v-model="form.PersonalRegistra.IdTipoDocumento"
                                hide-details="auto"
                                :error="form.errors.has('PersonalRegistra.IdTipoDocumento')"
                                :error-messages="form.errors.get('PersonalRegistra.IdTipoDocumento')"
                                :readonly="readonly"
                                @change="changeTipoDoc"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="N° Documento"
                                v-model="form.PersonalRegistra.NumeroDocumento"
                                hide-details="auto"
                                :error="form.errors.has('PersonalRegistra.NumeroDocumento')"
                                :error-messages="form.errors.get('PersonalRegistra.NumeroDocumento')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>                       
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                type="date"
                                label="F.Nacimiento"
                                v-model="form.PersonalRegistra.FechaNacimiento"
                                hide-details="auto"
                                :error="form.errors.has('PersonalRegistra.FechaNacimiento')"
                                :error-messages="form.errors.get('PersonalRegistra.FechaNacimiento')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.paises"
                                label="País"
                                v-model="form.PersonalRegistra.IdPais"
                                hide-details="auto"
                                :error="form.errors.has('PersonalRegistra.IdPais')"
                                :error-messages="form.errors.get('PersonalRegistra.IdPais')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.tiposEmpleado"
                                label="Profesión"
                                v-model="form.PersonalRegistra.IdTipoEmpleado"
                                hide-details="auto"
                                :error="form.errors.has('PersonalRegistra.IdTipoEmpleado')"
                                :error-messages="form.errors.get('PersonalRegistra.IdTipoEmpleado')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.condicionesTrabajo"
                                label="Condición"
                                v-model="form.PersonalRegistra.IdCondicion"
                                hide-details="auto"
                                :error="form.errors.has('PersonalRegistra.IdCondicion')"
                                :error-messages="form.errors.get('PersonalRegistra.IdCondicion')"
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

import BuscadorEmpleado from '../Common/BuscadorEmpleado.vue';
import BuscadorMedico from '../Common/BuscadorMedico.vue';
import HisResponsable from './HisResponsable.vue'

export default {
    props: {
        form: { type: Object },
        meta: { type: Object },
        readonly: { type: Boolean, default: false },
    },

    components: {
        HisResponsable,
        BuscadorMedico,
        BuscadorEmpleado
    },

    data() {
        return {
        }
    },

    mounted(){
        console.log('estable::'+JSON.stringify(this.form.Establecimiento))
        
    },

    computed: {

        dataAtiende(){
            return [ {value: this.form.PersonalAtiende.IdEmpleado , text: this.form.PersonalAtiende.Empleado}]
        },

        dataRegistra(){
            return [ {value: this.form.PersonalRegistra.IdEmpleado , text: this.form.PersonalRegistra.Empleado}]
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

        selectedAtiende(data){
            if (data) {
                data.Empleado.FechaNacimiento = this.$moment(data.Empleado.FechaNacimiento).format('YYYY-MM-DD')
                this.form.PersonalAtiende.fill(data.Empleado)
            }
            
        },

        selectedRegistra(data){
            if(data){
                data.Empleado.FechaNacimiento = this.$moment(data.Empleado.FechaNacimiento).format('YYYY-MM-DD')
                this.form.PersonalRegistra.fill(data.Empleado)
            }
            
        },

        clearBuscadorMedico(){
            //this.$nextTick(() => {
            if(this.$refs.BuscadorMedico){
                this.$refs.BuscadorMedico.clear()
                this.$refs.BuscadorEmpleado.clear()
            }
                
            //})
            
        }


    }
}
</script>

<style>

</style>
