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
                                v-model="form.FechaAtencion"
                                hide-details="auto"
                                :error="form.errors.has('FechaAtencion')"
                                :error-messages="form.errors.get('FechaAtencion')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        

                        <v-col cols="12" md="9" sm="8">
                            <v-row>
                                <v-col cols="12" md="9" sm="8">
                                    <v-select dense outlined
                                        :items="meta.servicios"
                                        label="Personal que atiende"
                                        v-model="form.PersonalAtiende"
                                        hide-details="auto"
                                        :error="form.errors.has('PersonalAtiende')"
                                        :error-messages="form.errors.get('PersonalAtiende')"
                                        @change="() => {
                                            form.CodigoOfertaFlexible = null
                                        }"
                                        :readonly="readonly"
                                    ></v-select>
                                </v-col>
                                <v-col cols="12" md="3" sm="4">
                                    <v-text-field dense outlined
                                        label="Cod.Oferta"
                                        v-model="form.CodigoOfertaFlexible"
                                        hide-details="auto"
                                        :error="form.errors.has('CodigoOfertaFlexible')"
                                        :error-messages="form.errors.get('CodigoOfertaFlexible')"
                                        :disabled="form.PersonalAtiende!=4"
                                        :readonly="readonly"
                                    ></v-text-field>
                                </v-col>

                                <v-col cols="12" md="9" sm="8">
                                    <v-text-field dense outlined
                                        label="Referencia Realizada Por"
                                        v-model="form.OrigenRef"
                                        hide-details="auto"
                                        :error="form.errors.has('OrigenRefRenaes')"
                                        :error-messages="form.errors.get('OrigenRefRenaes')"
                                        readonly
                                        clearable
                                        @click:clear="() => {
                                            form.OrigenRef = null;
                                            form.OrigenRefRenaes = null;
                                        }"
                                        :disabled="form.IdTipoAtencion!=2 || readonly"
                                    >
                                        <template #append v-if="form.IdTipoAtencion==2">
                                            <BuscadorIPRESS @click:row="handleBuscadorIPRESS" v-if="!readonly"/>
                                        </template>
                                    </v-text-field>
                                </v-col>
                                <v-col cols="12" md="3" sm="4">
                                    <v-text-field dense outlined
                                        label="N° Referencia"
                                        v-model="form.OrigenRefNumero"
                                        hide-details="auto"
                                        :error="form.errors.has('OrigenRefNumero')"
                                        :error-messages="form.errors.get('OrigenRefNumero')"
                                        :disabled="form.IdTipoAtencion!=2"
                                        :readonly="readonly"
                                    ></v-text-field>
                                </v-col>
                            </v-row>
                        </v-col>
                        <v-col cols="12" md="3" sm="4">
                            <v-row>
                                <v-col cols="12">
                                    <v-select dense outlined
                                        :items="meta.lugaresAtencion"
                                        label="Lugar de atencion"
                                        v-model="form.IdLugarAtencion"
                                        hide-details="auto"
                                        :error="form.errors.has('IdLugarAtencion')"
                                        :error-messages="form.errors.get('IdLugarAtencion')"
                                        :readonly="readonly"
                                    ></v-select>
                                </v-col>
                                <v-col cols="12">
                                    <v-select dense outlined
                                        :items="meta.tiposAtencion"
                                        label="Tipo de Atencion"
                                        v-model="form.IdTipoAtencion"
                                        hide-details="auto"
                                        :error="form.errors.has('IdTipoAtencion')"
                                        :error-messages="form.errors.get('IdTipoAtencion')"
                                        @change="() => {
                                            form.OrigenRef = null
                                            form.OrigenRefRenaes = null
                                            form.OrigenRefNumero = null
                                        }"
                                        :readonly="readonly"
                                    ></v-select>
                                </v-col>
                            </v-row>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>

        <!-- Datos del asegurado -->
        <v-col cols="12" md="8">
            <v-card outlined>
                <v-card-subtitle>
                    <b>Datos del Asegurado / Usuario</b>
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
                            <v-text-field dense outlined
                                :label="`Filiación ID: ${form.IdSiasis}`"
                                :value="_Afiliacion"
                                hide-details="auto"
                                :error="form.errors.has('CodigoAfiliacion') || form.errors.has('IdSiasis')"
                                :error-messages="form.errors.get('CodigoAfiliacion') || form.errors.get('IdSiasis')"
                                readonly
                            ></v-text-field>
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
                        <v-col cols="12" sm="4">
                            <v-select dense outlined
                                :items="meta.etnias"
                                :label="`Etnia ${form.IdEtnia}`"
                                v-model="form.IdEtnia"
                                hide-details="auto"
                                :error="form.errors.has('IdEtnia')"
                                :error-messages="form.errors.get('IdEtnia')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-select dense outlined
                                :items="meta.condicionesMaterna"
                                label="Salud Materna"
                                v-model="form.IdCondicionMaterna"
                                hide-details="auto"
                                :error="form.errors.has('IdCondicionMaterna')"
                                :error-messages="form.errors.get('IdCondicionMaterna')"
                                @change="() => {
                                    if(![1, 2].includes(form.IdCondicionMaterna)){
                                        form.FechaParto = null
                                    }
                                }"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>

                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                type="date"
                                label="Fecha Parto"
                                v-model="form.FechaParto"
                                hide-details="auto"
                                :error="form.errors.has('FechaParto')"
                                :error-messages="form.errors.get('FechaParto')"
                                :disabled="![1, 2].includes(form.IdCondicionMaterna)"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="4">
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
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                type="date"
                                label="F.Fallecimiento"
                                v-model="form.FechaFallecimiento"
                                hide-details="auto"
                                :error="form.errors.has('FechaFallecimiento')"
                                :error-messages="form.errors.get('FechaFallecimiento')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>

        <!-- Afiliación del seguro -->
        <v-col cols="12" sm="4">
            <v-card outlined>
                <v-card-subtitle>
                    <b>Afiliación del seguro</b>
                </v-card-subtitle>
                <!-- <v-card-text>
                    <v-row>
                        contenido...
                    </v-row>
                </v-card-text> -->
            </v-card>
        </v-col>

        <!-- Datos de la atencion -->
        <v-col cols="12" sm="4">
            <v-card outlined>
                <v-card-subtitle>
                    <b>Datos de la atencion</b>
                </v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <v-col cols="12">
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
                        <v-col cols="12">
                            <v-autocomplete dense outlined
                                :items="meta.ups"
                                :label="`UPS ${form.CodigoUps}`"
                                v-model="form.CodigoUps"
                                hide-details="auto"
                                :error="form.errors.has('CodigoUps')"
                                :error-messages="form.errors.get('CodigoUps')"
                                :readonly="readonly"
                            ></v-autocomplete>
                        </v-col>
                        <!-- CodigoAutorizacion -->
                        <v-col cols="6">
                            <v-text-field dense outlined
                                placeholder="____-____-____"
                                label="Cod.Autorización"
                                v-model="form.CodigoAutorizacion"
                                hide-details="auto"
                                :error="form.errors.has('CodigoAutorizacion')"
                                :error-messages="form.errors.get('CodigoAutorizacion')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- FuaVinculado -->
                        <v-col cols="6">
                            <v-text-field dense outlined
                                placeholder="____-____-____"
                                label="Fua Vinculado"
                                v-model="form.FuaVinculado"
                                hide-details="auto"
                                :error="form.errors.has('FuaVinculado')"
                                :error-messages="form.errors.get('FuaVinculado')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>

        <!-- Concepto Prestacional -->
        <v-col cols="12" sm="4">
            <v-card outlined>
                <v-card-subtitle>
                    <b>Concepto Prestacional ({{ form.CodigoPrestacion }})</b>
                </v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <v-col cols="12">
                            <v-select dense outlined
                                :items="meta.modalidadesAtencion"
                                label="Modalidad Atencion"
                                v-model="form.IdModalidadAtencion"
                                hide-details="auto"
                                :error="form.errors.has('IdModalidadAtencion')"
                                :error-messages="form.errors.get('IdModalidadAtencion')"
                                @change="() => {
                                    form.CpAutorizacion = null;
                                    form.CpMonto = null;
                                }"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="N° Autorizacion"
                                v-model="form.CpAutorizacion"
                                hide-details="auto"
                                :error="form.errors.has('CpAutorizacion')"
                                :error-messages="form.errors.get('CpAutorizacion')"
                                :disabled="![2,3,6].includes(form.IdModalidadAtencion)"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="Monto"
                                v-model="form.CpMonto"
                                hide-details="auto"
                                :error="form.errors.has('CpMonto')"
                                :error-messages="form.errors.get('CpMonto')"
                                :disabled="![2,3,6].includes(form.IdModalidadAtencion)"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>
        <!-- Hospitalización -->
        <v-col cols="12" sm="4">
            <v-card outlined>
                <v-card-subtitle>
                    <b>Hospitalización</b>
                </v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                type="date"
                                label="F.Ingreso"
                                v-model="form.FechaIngresoHos"
                                hide-details="auto"
                                :error="form.errors.has('FechaIngresoHos')"
                                :error-messages="form.errors.get('FechaIngresoHos')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                type="date"
                                label="F.Alta"
                                v-model="form.FechaAltaHos"
                                hide-details="auto"
                                :error="form.errors.has('FechaAltaHos')"
                                :error-messages="form.errors.get('FechaAltaHos')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                type="date"
                                label="F.Corte Admin."
                                v-model="form.FechaCorteAdmin"
                                hide-details="auto"
                                :error="form.errors.has('FechaCorteAdmin')"
                                :error-messages="form.errors.get('FechaCorteAdmin')"
                                :disabled="form.IdDestinoAsegurado!=9"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>

        <!-- Datos de salida -->
        <v-col cols="12">
            <v-card outlined>
                <v-card-subtitle>
                    <b>Datos de salida</b>
                </v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <v-col cols="12" md="7" sm="6">
                            <v-text-field dense outlined
                                label="Se Refiere/Contrarefiere A"
                                v-model="form.DestinoRef"
                                hide-details="auto"
                                :error="form.errors.has('DestinoRefRenaes')"
                                :error-messages="form.errors.get('DestinoRefRenaes')"
                                readonly
                                clearable
                                @click:clear="() => {
                                    form.DestinoRef = null;
                                    form.DestinoRefRenaes = null;
                                }"
                                :disabled="![3,4,5,6].includes(form.IdDestinoAsegurado)"

                                append-icon="mdi-magnify"
                                @click:append="openBuscarEstablecimiento()"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" md="2" sm="3">
                            <v-text-field dense outlined
                                label="N° Ref/Contraref"
                                v-model="form.DestinoRefNumero"
                                hide-details="auto"
                                :error="form.errors.has('DestinoRefNumero')"
                                :error-messages="form.errors.get('DestinoRefNumero')"
                                :disabled="![3,4,5,6].includes(form.IdDestinoAsegurado)"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>

                        <v-col cols="12" md="3" sm="3">
                            <v-select dense outlined
                                :items="meta.destinosAsegurado"
                                label="Destino del asegurado"
                                v-model="form.IdDestinoAsegurado"
                                hide-details="auto"
                                :error="form.errors.has('IdDestinoAsegurado')"
                                :error-messages="form.errors.get('IdDestinoAsegurado')"
                                @change="() => {
                                    if( ![3,4,5,6].includes(form.IdDestinoAsegurado) ){
                                        form.DestinoRef = null
                                        form.DestinoRefRenaes = null
                                        form.DestinoRefNumero = null
                                    }
                                    this.form.FechaCorteAdmin = null
                                }"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>

        <v-col cols="12">
            <HisResponsable
                :form="form"
                :meta="meta"
                :readonly="readonly"
            />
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
