<template>
    <v-card outlined>
        <EvolucionSV :form="form" :readMode="readMode" />
        <v-divider class="ma-0"></v-divider>
        <EvolucionFB :form="form" :readMode="readMode" />
        <v-divider class="ma-0"></v-divider>
        <v-card-subtitle class="py-2">
            <v-icon size="20" left>mdi-information</v-icon>
            <span>ATENCIÓN</span>
        </v-card-subtitle>
        <v-row class="ma-0 pt-0">
            <!-- Fecha -->
            <v-col cols="12" sm="6">
                <v-text-field dense outlined
                    type="datetime-local"
                    label="Fecha"
                    v-model="form.Fecha"
                    hide-details="auto"
                    :error="form.errors.has('Fecha')"
                    :error-messages="form.errors.get('Fecha')"
                    :disabled="action != 'create'"
                ></v-text-field>
            </v-col>
            <!-- IdMedico -->
            <v-col cols="12" sm="6">
                <v-text-field dense outlined
                    :label="`Medico ${this.form.IdMedico || ''}`"
                    :value="form.Medico"
                    hide-details="auto"
                    :error="form.errors.has('IdMedico')"
                    :error-messages="form.errors.get('IdMedico')"
                    readonly
                    :disabled="action != 'create'"
                >
                    <template slot="append" v-if="action=='create'">
                        <BuscadorMedico btnText="" btnIcon @click:row="handleBuscadorMedico"/>
                    </template>
                </v-text-field>
            </v-col>
        </v-row>

        <!-- Subjetivo -->
        <v-row class="m-2" v-if="esEvolucionCero==false || evolucion.IdTipoServicio == IdServicioHospi">
            <v-col cols="12">
                <v-textarea dense rows="2" outlined
                    v-model="form.Subjetivo"
                    label="Subjetivo*"
                    hide-details="auto"
                    :error="form.errors.has('Subjetivo')"
                    :error-messages="form.errors.get('Subjetivo')"></v-textarea>
            </v-col>
        </v-row>

        <!-- ANAMNESIS -->
        <div v-if="esEvolucionCero && evolucion.IdTipoServicio != IdServicioHospi">
            <v-divider class="my-0"></v-divider>
            <v-card-subtitle>
                <v-icon size="20" left>mdi-clipboard-edit-outline</v-icon>
                <span>ANAMNESIS</span>
            </v-card-subtitle>
            <v-row class="mx-2 pb-5">
                <!-- Motivo -->
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined
                        rows="2"
                        label="Motivo de consulta"
                        v-model="form.Motivo"
                        hide-details="auto"
                        :error="form.errors.has('Motivo')"
                        :error-messages="form.errors.get('Motivo')"
                    ></v-textarea>
                </v-col>
                <!-- TiempoEnfermedad -->
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined
                        rows="2"
                        label="Tiempo de efermedad"
                        v-model="form.TiempoEnfermedad"
                        hide-details="auto"
                        :error="form.errors.has('TiempoEnfermedad')"
                        :error-messages="form.errors.get('TiempoEnfermedad')"
                    ></v-textarea>
                </v-col>
                <!-- Relato -->
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined
                        rows="2"
                        label="Relato"
                        v-model="form.Relato"
                        hide-details="auto"
                        :error="form.errors.has('Relato')"
                        :error-messages="form.errors.get('Relato')"
                    ></v-textarea>
                </v-col>
                <!-- Antecedentes -->
                <v-col cols="12" sm="6">
                    <v-textarea dense outlined
                        rows="2"
                        label="Antecedentes"
                        v-model="form.Antecedentes"
                        hide-details="auto"
                        :error="form.errors.has('Antecedentes')"
                        :error-messages="form.errors.get('Antecedentes')"
                    ></v-textarea>
                </v-col>
                <!-- Rams -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Rams"
                        v-model="form.Rams"
                        hide-details="auto"
                        :error="form.errors.has('Rams')"
                        :error-messages="form.errors.get('Rams')"
                    ></v-text-field>
                </v-col>
                <!-- Transfusiones -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Transfusiones"
                        v-model="form.Transfusiones"
                        hide-details="auto"
                        :error="form.errors.has('Transfusiones')"
                        :error-messages="form.errors.get('Transfusiones')"
                    ></v-text-field>
                </v-col>
            </v-row>
        </div>

        <!-- EXAMEN FISICO -->
        <v-divider class="my-0"></v-divider>
        <v-card-subtitle>
            <v-icon size="20" left>mdi-human</v-icon>
            <span>EXAMEN FISICO</span>
        </v-card-subtitle>
        <v-row class="mx-2">
            <v-col cols="12">
                <ExamenFisico :form="form" />
                <ErrorMessage class="pt-3" v-if="form.errors.has('ExamenFisico')"
                    :message="form.errors.get('ExamenFisico')" />
            </v-col>
        </v-row>


        <div v-if="esEvolucionCero==false || evolucion.IdTipoServicio == IdServicioHospi">
            <v-divider class="mb-0"></v-divider>
            <v-row class="mx-2 mt-3">
                <!-- Apreciacion -->
                <v-col cols="12">
                    <v-textarea dense outlined
                        rows="2"
                        label="Apreciacion"
                        v-model="form.Apreciacion"
                        hide-details="auto"
                        :error="form.errors.has('Apreciacion')"
                        :error-messages="form.errors.get('Apreciacion')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-select dense outlined clearable
                        label="Evolución"
                        :items="EstadosEvolucion"
                        v-model="form.EstadoEvolucion"
                        hide-details="auto"
                        :error="form.errors.has('EstadoEvolucion')"
                        :error-messages="form.errors.get('EstadoEvolucion')"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-select dense outlined clearable
                        label="Pronóstico"
                        :items="Pronosticos"
                        v-model="form.Pronostico"
                        hide-details="auto"
                        :error="form.errors.has('Pronostico')"
                        :error-messages="form.errors.get('Pronostico')"
                    ></v-select>
                </v-col>
                <error-message :message="form.errors.get('IdAtencion')" />
                <error-message :message="form.errors.get('IdServicio')" />
            </v-row>
        </div>
        <v-divider></v-divider>
       

        <v-row class="mx-2 pb-5">
                <!-- pregunta -->
            <v-col cols="12" sm="12">
                <span><strong> ¿En esta evolución se está indicando transferencia de UPSS o alta? </strong></span>
                <v-radio-group
                    :disabled="readMode"
                    class="mt-2 custom-label"
                    outlined
                    hide-details="auto"
                    v-model="form.SeHospitaliza"
                    row
                    :error="form.errors.has('SeHospitaliza')"
                    :error-messages="form.errors.get('SeHospitaliza')"
                    >
                    <v-radio
                        label="SI"
                        value="SI"
                    ></v-radio>
                    <v-radio
                        label="NO"
                        value="NO"
                    ></v-radio>
                </v-radio-group>
            </v-col>
            <v-col cols="12" v-if="(evolucion.SeHospitaliza == 'SI'  && evolucion.IdAtencion == this.estanciaActual.IdAtencion)" class="pt-0">
                <v-alert dense
                    outlined
                    type="info"
                    border="left"
                    class="mb-0"
                >
                    <div class="text-caption">
                        <h6>{{ message }}</h6>
                    </div>
                </v-alert>
            </v-col>
        </v-row>

        <v-card-actions class="mx-3" v-if="form.IdEvolucion">
            <v-btn
                v-if="(form.IdEvolucion != evolucionCeroAtencion.IdEvolucion || evolucion.IdTipoServicio == IdServicioHospi) && (evolucion.SeHospitaliza=='NO' || evolucion.IdAtencion != estanciaActual.IdAtencion)"
                @click="printEvolucion()"
                title="Imprimir evolucion"
                class="info"
            >
                <v-icon left>mdi-file-eye-outline</v-icon>
                EVOLUCIÓN
            </v-btn>

            <v-btn
                v-if="form.GeneraEnfermedadActual && (evolucion.SeHospitaliza=='NO' || evolucion.IdAtencion != estanciaActual.IdAtencion)" 
                @click="printEnfermedadActual()"
                title="Formato enfermedad actual"
                class="warning"
            >
                <v-icon left>mdi-file-eye-outline</v-icon>
                ENFERMEDAD ACTUAL
            </v-btn>

            <v-btn
                v-if="form.IdEvolucion == evolucionCeroAtencion.IdEvolucion && evolucion.IdTipoServicio != IdServicioHospi && evolucionCeroAtencion.SeHospitaliza=='NO'"
                @click="printHistoria()"
                title="Historia de emergencia"
                class="emergencia"
            >
                <v-icon left>mdi-file-document-outline</v-icon>
                HISTORIA
            </v-btn>

            <v-spacer></v-spacer>

            <v-btn color="error"
                @click="onDelete()"
                :loading="deleting"
                v-if="esEvolucionActual"
                :disabled="ateEmTieneAlta"
            >
                Eliminar
            </v-btn>
            <v-btn color="primary"
                @click="onSubmit()"
                :loading="saving"
                v-if="!readMode"
                :disabled="ateEmTieneAlta"
            >
                Guardar
            </v-btn>
        </v-card-actions>
        <!-- <HistoriaEmergencia ref="HistoriaEmergencia" :IdAtencion="form.IdAtencion" /> -->
    </v-card>
</template>

<script>
import ExamenFisico from './ExamenFisico.vue'
import EvolucionSV from './EvolucionSV.vue'
import EvolucionFB from './FuncionBiologica/EvolucionFB.vue'
import { mapState, mapGetters } from 'vuex'
// import HistoriaEmergencia from './../Atencion/HistoriaEmergencia.vue'
export default {
    props: {
        evolucionCero: { type: Object, default: () => {} },
        //esEvolucionCero: { type: Boolean, default: false },
        esEvolucionActual: { type: Boolean, default: false },
        readMode: { type: Boolean, default: false },
        evoluciones: { type: Array, default: () => [] },
        evolucion: { type: Object, default: () => {} }, //add
    },

    components: {
        ExamenFisico,
        EvolucionSV,
        EvolucionFB
        // HistoriaEmergencia,
    },

    data() {
        return {

            action: null,
            saving: false,
            deleting: false,

            form: new Form({
                IdEvolucion: null,
                IdAtencion: null,
                IdServicio: null,
                SecuenciaEstancia: null,
                IdMedico: null,
                Medico: null,
                Fecha: null,

                Subjetivo: null,
                // Objetivo
                EFGeneral: null,
                EFRespiratorio: null,
                EFCardiovascular: null,
                EFAbdomen: null,
                EFNeurologico: null,
                EFGenitourinario: null,
                EFLocomotor: null,
                Otros: null,

                Apreciacion: null,

                Motivo: null,
                TiempoEnfermedad: null,
                Relato: null,
                Antecedentes: null,

                IdSignoVital: null,
                SignoVital: {},

                Rams: {},
                Transfusiones: {},
                GeneraEnfermedadActual: false,
                SeHospitaliza: 'NO', // add
                FuncionesBiologicas: [],
                EstadoEvolucion: null,
                Pronostico: null,  
            }),
            IdServicioHospi: 3,

            EstadosEvolucion: [
                {text : 'Favorable', value: 'Favorable'},
                {text : 'Estacionario', value: 'Estacionario'},
                {text : 'Desfavorable', value: 'Desfavorable'},
                {text : 'Tórpida', value: 'Tórpida'},
            ],

            Pronosticos: [
                {text : 'Bueno', value: 'Bueno'},
                {text : 'Reservado', value: 'Reservado'},
                {text : 'Malo', value: 'Malo'},
                {text : 'Muy Reservado', value: 'Muy Reservado'},
            ]
        }
    },

    computed: {
        ...mapState({
            medicos: state => state.repo.maestras.medicos,
            //evolucion: state => state.emergencia.evolucion.form,
            estanciaActual: (state) => state.emergencia.atencion.estanciaActual,
            //alta: state => state.emergencia.atencion.alta,
        }),

        esHospi(){
            return this.estanciaActual.IdTipoServicio === this.IdServicioHospi
        },

        message(){ //add
            return `La Hoja de ${this.esEvolucionCero ? (this.esHospi ? 'Evolución' :'Historia Clínica ') : 'Evolución '} 
                    ${(this.evolucion.GeneraEnfermedadActual ? ' y Enfermedad Actual ' :'')}  se imprimirá en la opción Egreso`
        },

        evolucionCeroAtencion() {
            return this.$store.getters['emergencia/atencion/GET_EVOLUCION_CERO_ATENCION'](this.form.IdAtencion);
        },

        esEvolucionCero(){
            return this.evolucion.IdEvolucion == this.evolucionCeroAtencion.IdEvolucion
        }

    },

    methods: {
        setData(data) {
            //console.log('data::'+JSON.stringify(data))
            
            const dataTmp = JSON.parse(JSON.stringify(data))
            dataTmp.Fecha = this.$moment(dataTmp.Fecha).format('YYYY-MM-DDTHH:mm')
            this.form.fill(dataTmp)
        },


        handleBuscadorMedico(medico) {
            this.form.IdMedico = medico.IdMedico
            this.form.Medico = medico.ApellidosNombres
        },

        printEvolucion(tipo='evolucion') {
            window.open(`/emergencia/evoluciones/${this.form.IdEvolucion}/reporte?tipo=${tipo}`, '_blank')
        },

        printEnfermedadActual() {
            window.open(`/emergencia/evoluciones/${this.form.IdEvolucion}/reporteEnfermedad`, '_blank')
        },

        printHistoria() {
            window.open(`/emergencia/atenciones/${this.form.IdAtencion}/historia`, '_blank')
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = 'PUT'
                const url = `/emergencia/evoluciones/${this.form.IdEvolucion}`
                const { data } = await this.form.submit(method, url)
                // return;
                this.$toast('success', 'Datos guardados!', { })
                this.$store.commit('emergencia/atencion/UPDATE_EVOLUCION', data.data)          
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async onDelete(){
            const message = `Está seguro de realizar la acción. ¿Desea continuar?`
            this.$store.dispatch('DIALOG_CONFIRM', {
                title: 'Eliminar evolución',
                message: message,
                callback: () => {
                   this.delete();
                },
            });
            /*
            this.$store.dispatch("SHOW_CONFIRM", {
                title: "Eliminar evolución",
                message: message,
                callback: () => {
                    this.delete();
                },
            });*/
        },

        async delete() {
            if(!this.validateDelete()) return
            try {
                this.deleting = true
                const method = 'DELETE'
                const url = `/emergencia/evoluciones/${this.form.IdEvolucion}`
                const { data } = await this.form.submit(method, url)
                const res = data.data
                if(res.status) {
                    // this.$toast('success', res.message)
                    this.$toast('success', 'Evolucion eliminada!', { position: "toast-top-center" })
                    this.$store.commit('emergencia/atencion/DELETE_EVOLUCION', this.form.IdEvolucion)
                    this.seleccionarUltimaEvolucion()
                }else {
                    this.$toast('error', res.message)
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.deleting = false
            }
        },

        seleccionarUltimaEvolucion() {
            const evoluciones = this.$store.state.emergencia.atencion.evoluciones

            if(evoluciones.length > 0) {
                const ultimaEvolucion = evoluciones[0]
                this.$router.push({
                    name: 'emer.atencion.evolucion.consulta',
                    params: {
                        IdEvolucion: ultimaEvolucion.IdEvolucion,
                    }
                })
            } else {
                this.$router.push({
                    name: 'emer.atencion.evolucion.blank',
                    params: {
                        IdEvolucion: 0,
                    }
                })
            }
        },

        validateDelete(){
            const errors = []
            const evolucion = this.evoluciones.find(x => x.IdEvolucion == this.form.IdEvolucion)
            const nroRecetas = evolucion.RecetasFarm.length
            const nroSolicitudes = evolucion.RecetasServ.length
            const nroInterconsultas = evolucion.Interconsultas.length
            const nroProcedimientos = evolucion.Procedimientos.length

            // Validar si tiene recetas
            if(nroRecetas){
                errors.push(`${this.fc(nroRecetas)} Recetas`)
            }

            // Validar si tiene recetas
            if(nroSolicitudes){
                errors.push(`${this.fc(nroSolicitudes)} Solicitudes`)
            }

            // Validar si tiene interconsultas
            if(nroInterconsultas){
                errors.push(`${this.fc(nroInterconsultas)} Interconsultas`)
            }

            // Validar si tiene interconsultas
            if(nroProcedimientos){
                errors.push(`${this.fc(nroProcedimientos)} Interconsultas`)
            }

            if(errors.length){
                const list = errors.map((error) => `<li>${error}</li>`).join('')
                const message = `No se puede eliminar la evolución, tiene recursos asociados:\n <ul>${list}</ul>`
                this.$toast('error', message)
            }

            return errors.length==0
        },

        // formatear cantidad a dos digitos
        fc(value){
            return String(value).padStart(2, '0')
        },
    }
}
</script>

<style scoped>
    .custom-label >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>
