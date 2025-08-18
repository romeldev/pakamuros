<template>
    <v-card outlined width="850" class="mx-auto">
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
            <span>{{ trasladoHospi ? 'TRANSFERENCIA' : title }}</span>
            <v-spacer></v-spacer>
            <v-btn icon small title="Historial de reversiones" @click="$refs.HistoryReversionAlta.open(atencion.IdAtencion)">
                <v-icon right>mdi-history</v-icon>
            </v-btn>
            
        </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
            <v-row>

                
                 <!-- Info -->
                 <v-col cols="12">
                    <v-card outlined color="green lighten-5">
                        <v-card-text>
                            <v-row no-gutters>
                                <v-col cols="12">
                                    <b>Servicio:</b> {{ form.Servicio }}
                                </v-col>
                                <v-col cols="12">
                                    <b>Médico: </b>{{ form.Medico }}
                                </v-col>
                                <v-col cols="12">
                                    <b>Diagnósticos: </b>
                                    <ul class="mb-0 text-caption">
                                        <li v-for="(item, key) in form.Diagnosticos" :key="key">
                                            {{ `${item.Codigo} - ${item.Descripcion} (${item.SubClasificacion})` }}
                                        </li>
                                    </ul>
                                </v-col>
                                <v-col cols="6">
                                    <b>F. Alta: </b>{{ form.Fecha? $moment(form.Fecha).format('DD/MM/YYYY HH:mm'): '__/__/____ __:__' }}
                                </v-col>
                                <v-col cols="6">
                                    <b>Cama: </b>{{ form.Cama?? '_______________' }}
                                </v-col>
                            </v-row>
                        </v-card-text>
                    </v-card>

                    <span v-if="form.errors.has('IdServicio')" class="error--text text-caption ml-3">
                        {{ form.errors.get('IdServicio') }}
                    </span>
                    <span v-if="form.errors.has('IdMedico')" class="error--text text-caption ml-3">
                        {{ form.errors.get('IdMedico') }}
                    </span>
                    <span v-if="form.errors.has('Diagnosticos')" class="error--text text-caption ml-3">
                        {{ form.errors.get('Diagnosticos') }}
                    </span>
                </v-col>

                 <!-- Alerta responsable ultima evolucion diferente del responsable actual -->
                 <v-col cols="12" v-if="!registraAlta && form.TieneAlta===false">
                    <v-alert dense
                        outlined
                        type="error"
                        border="left"
                        class="mb-0"
                    >
                        <div class="text-caption">
                            El responsable de la última evolución es <b>{{ form.Medico }}</b> y será el responsable del alta. <br>
                        </div>
                        <div class="text-caption">
                            Si usted es un profesional de la salud y desea dar de alta a su nombre, debe registrar una nueva evolución.
                        </div>
                    </v-alert>
                </v-col>


                <!-- IdDestino -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense rows="2" outlined
                        :items="destinosAtencion"
                        label="Destino"
                        v-model="form.IdDestino"
                        hide-details="auto"
                        :error="form.errors.has('IdDestino')"
                        :error-messages="form.errors.get('IdDestino')"
                        :readonly="readonly || !registraAlta"
                        :loading="loadingMeta"
                    ></v-autocomplete>
                </v-col>
                <!-- IdTipo -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense rows="2" outlined
                        :items="tiposAlta"
                        label="Tipo"
                        v-model="form.IdTipo"
                        hide-details="auto"
                        :error="form.errors.has('IdTipo')"
                        :error-messages="form.errors.get('IdTipo')"
                        :readonly="readonly || !registraAlta"
                    ></v-autocomplete>
                </v-col>
                <!-- IdCondicion -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense rows="2" outlined
                        :items="meta.condicionesAlta"
                        label="Condición"
                        v-model="form.IdCondicion"
                        hide-details="auto"
                        :error="form.errors.has('IdCondicion')"
                        :error-messages="form.errors.get('IdCondicion')"
                        :readonly="readonly || !registraAlta"
                    ></v-autocomplete>
                </v-col>
                <!-- NroActaDef -->
                <v-col cols="12" sm="6">
                    <v-text-field dense rows="2" outlined
                        label="N° Acta defunción"
                        v-model="form.NroActaDef"
                        hide-details="auto"
                        :error="form.errors.has('NroActaDef')"
                        :error-messages="form.errors.get('NroActaDef')"
                        :disabled="!esDestinoMorgue"
                        :readonly="readonly || !registraAlta"
                    ></v-text-field>
                </v-col>
                <template v-if="!trasladoHospi">
                <!-- Enfermedad -->
                <v-col cols="12">
                    <v-textarea dense rows="2" outlined
                        label="Resumen de la enfermedad actual"
                        v-model="form.Enfermedad"
                        hide-details="auto"
                        :error="form.errors.has('Enfermedad')"
                        :error-messages="form.errors.get('Enfermedad')"
                        :readonly="readonly || !registraAlta"
                    ></v-textarea>
                </v-col>
                <!-- Procedimientos -->
                <v-col cols="12">
                    <v-textarea dense rows="2" outlined
                        label="Procedimientos"
                        v-model="form.Procedimientos"
                        hide-details="auto"
                        :error="form.errors.has('Procedimientos')"
                        :error-messages="form.errors.get('Procedimientos')"
                        :readonly="readonly || !registraAlta"
                    ></v-textarea>
                </v-col>
                <!-- Tratamientos -->
                <v-col cols="12">
                    <v-textarea dense rows="2" outlined
                        label="Tratamientos"
                        v-model="form.Tratamientos"
                        hide-details="auto"
                        :error="form.errors.has('Tratamientos')"
                        :error-messages="form.errors.get('Tratamientos')"
                        :readonly="readonly || !registraAlta"
                    ></v-textarea>
                </v-col>
                <!-- Pronostico -->
                <v-col cols="12">
                    <v-textarea dense rows="2" outlined
                        label="Pronóstico y evolución"
                        v-model="form.Pronostico"
                        hide-details="auto"
                        :error="form.errors.has('Pronostico')"
                        :error-messages="form.errors.get('Pronostico')"
                        :readonly="readonly || !registraAlta"
                    ></v-textarea>
                </v-col>
                <!-- Recomendaciones -->
                <v-col cols="12">
                    <v-textarea dense rows="2" outlined
                        label="Recomendaciones"
                        v-model="form.Recomendaciones"
                        hide-details="auto"
                        :error="form.errors.has('Recomendaciones')"
                        :error-messages="form.errors.get('Recomendaciones')"
                        :readonly="readonly || !registraAlta"
                    ></v-textarea>
                </v-col>
                </template>
                
            </v-row>
        </v-card-text>
        <v-card-actions class="d-flex flex-wrap">
            <v-btn v-if="ateEmTieneAlta" outlined color="success" @click="generatePapeleta()" :disabled="trasladoHospi">
                <v-icon left>mdi-file-document-arrow-right-outline</v-icon>
                PAPELETA
            </v-btn>
            <v-btn v-if="ateEmTieneAlta" outlined color="orange" @click="generateEpicrisis()" :disabled="trasladoHospi">
                <v-icon left>mdi-file-replace-outline</v-icon>
                EPICRISIS
            </v-btn>
            <v-btn v-if="ateEmTieneAlta" outlined color="info" @click="generateInformeAlta()" :disabled="trasladoHospi">
                <v-icon left>mdi-file-document-outline</v-icon>
                INFORME
            </v-btn>
            <v-btn
                v-if="esEvolucionCero && !esHospi && evolucionActual.SeHospitaliza=='SI' && ateEmTieneAlta"
                @click="printHistoria()"
                title="Historia de emergencia"
                class="emergencia"
            >
                <v-icon left>mdi-file-document-outline</v-icon>
                HISTORIA
            </v-btn>
            <v-btn
                v-if="evolucionEnfermedadActual.IdEvolucion && ateEmTieneAlta"
                @click="printEnfermedadActual(evolucionEnfermedadActual.IdEvolucion)"
                title="Enfermedad Actual"
                color="warning"
            >
                <v-icon left>mdi-file-document-outline</v-icon>
                Enf. Actual
            </v-btn>
            <v-btn
                v-if="(!esEvolucionCero || esHospi) && evolucionActual.SeHospitaliza=='SI' && ateEmTieneAlta"
                @click="printEvolucion()"
                title="Imprimir evolucion"
                class="info"
            >
                <v-icon left>mdi-file-eye-outline</v-icon>
                EVOLUCIÓN
            </v-btn>
            <v-spacer></v-spacer>
            <v-btn class="success" :loading="saving" @click="onSave()" v-if="!readonly" :disabled="!registraAlta">{{ btn }}</v-btn>
            <v-btn class="error" :loading="saving" @click="onDelete()" v-else :disabled="!registraAlta">{{ btn }}</v-btn>
        </v-card-actions>
        <RevertirAlta ref="RevertirAlta" />
        <HistoryReversionAlta ref="HistoryReversionAlta" />
    </v-card>
</template>

<script>
import { mapState, mapGetters } from 'vuex';
import RevertirAlta from './components/RevertirAlta.vue';
import HistoryReversionAlta from './components/HistoryReversionAlta.vue';

export default {

    components:{
        RevertirAlta,
        HistoryReversionAlta
    },

    data() {
        return {
            icon: 'mdi-door-open',
            title: 'ALTA',
            saving: false,

            form: new Form({
                Fecha: null,
                IdServicio: null,
                IdMedico: null,

                IdDestino: null,
                IdTipo: null,
                IdCondicion: null,
                NroActaDef: null,
                IdCama: null,

                Pronostico: null,
                Recomendaciones: null,
                Enfermedad: null,
                Procedimientos: null,
                Tratamientos: null,

                Diagnosticos: [],

                // Relaciones
                Servicio: null,
                Cama: null,
                Medico: null,
                TieneAlta: false,
            }),


            meta: {
                tiposReferencia: [],
                destinosAtencion: [],
                tiposAlta: [],
                condicionesAlta: [],
            },
            loadingMeta: false,
            TRASLADO_HOSPITALIZACION: 6,
        }
    },

    computed: {
        ...mapState({
            atencion: state => state.emergencia.atencion.atencion,
            //estancias: state => state.emergencia.atencion.estancias || [],
            //evoluciones: state => state.emergencia.atencion.evoluciones || [],
            alta: state => state.emergencia.atencion.alta,
            estanciaActual: state => state.emergencia.atencion.estanciaActual,
            estanciasEmerH: state => state.emergencia.atencion.emerHospi?.Estancias
        }),

        ...mapGetters({
            evolucionCero: 'emergencia/atencion/GET_EVOLUCION_CERO',
            evolucionActual: 'emergencia/atencion/GET_EVOLUCION_ACTUAL',
            evolucionEnfermedadActual:'emergencia/atencion/GET_EVOLUCION_ENFERMEDAD_ACTUAL',
        }),

        readonly() {
            return !!this.alta?.Fecha
        },

        btn(){
            if(!this.readonly){
                return this.form.IdTipo == 6 ? 'TRANSFERIR' : 'DAR DE ALTA'
            }else {
                return this.form.IdTipo == 6 ? 'REVERTIR TRANSFERENCIA' : 'REVERTIR ALTA'
            }
            
        },

        destinosAtencion(){
            return this.meta.destinosAtencion.filter(item => item.IdTipoServicio == this.estanciaActual.IdTipoServicio)
        },
         
        recibidoHospi(){
            return this.estanciasEmerH ? this.estanciasEmerH[0]?.Recibido : false
        },

        trasladoHospi(){
            return this.form.IdTipo == 6
        },

        registraAlta(){
            return this.form.IdMedico == this.$user().IdMedico
        },

        esEvolucionCero(){
            return this.evolucionActual.IdEvolucion == this.evolucionCero.IdEvolucion
        },

        esHospi(){
            return this.estanciaActual.IdTipoServicio === 3
        },

        esDestinoMorgue(){
            const destino =  this.destinosAtencion.find(item => item.value == this.form.IdDestino)
            const esMorgue = destino?.Codigo.trim() == 'M'
            if(!esMorgue) this.form.NroActaDef = null
            return esMorgue
        },

        tiposAlta(){
            if(this.esHospi){
                return this.meta.tiposAlta.filter(item => item.value != this.TRASLADO_HOSPITALIZACION)
            }else{
                return this.meta.tiposAlta
            }
        }

    },

    watch: {
        'alta': {
            deep: true,
            immediate: true,
            handler(value) {
                this.form.reset()
                if(value) {
                    //console.log('actualiza alta form', value)
                    this.form.fill(value)
                }else {
                    // console.log('calcular los datos por defaul del alta')
                    this.initForm()
                }
            },
        },
    },

    mounted() {
        this.getMeta()
        
    },

    methods: {
        initForm() {
            const evolucion = this.evolucionActual ?? null // this.evoluciones[0]?? null         

            if(evolucion) {
                this.form.TieneAlta = false
                this.form.IdServicio = evolucion.IdServicio
                this.form.Servicio = evolucion.Servicio

                this.form.IdMedico = evolucion.IdMedico
                this.form.Medico = evolucion.Medico

                if(this.estanciaActual) {
                    this.form.IdCama = this.estanciaActual.IdCama
                    this.form.Cama = this.estanciaActual.Cama?.Codigo || null
                }

                this.form.Diagnosticos = evolucion.Diagnosticos.map(item => {
                    const codigoSubClasificacion = item.SubClasificacionDx.charAt(0).toUpperCase();
                    return {
                        IdDiagnostico: item.IdDiagnostico,
                        Codigo: item.Codigo,
                        Descripcion: item.Diagnostico,
                        SubClasificacion: item.SubClasificacionDx,
                        Orden: item.OrdenDx,
                        IdOrden: item.IdOrdenDx,
                    }
                })
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaAltaForm'
                }
                const {data} = await axios.get('/emergencia/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async onSave() {
            try {
                this.saving = true
                const {data} = await this.form.put(`/emergencia/atenciones/${this.atencion.IdAtencion}/alta`)
                this.$toast('success', 'Alta registrada correctamente!')
                this.$store.commit('emergencia/atencion/SET_ALTA', data.data)
                this.$store.commit('emergencia/atencion/UPDATE_EVOLUCION_SE_HOSPITALIZA',  { Id: this.evolucionActual.IdEvolucion, Valor: 'SI'})
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocrrió un error al registrar el alta')
            } finally {
                this.saving = false
            }
        },

        async onDelete() {
            if(this.form.IdTipo == 6 && this.recibidoHospi){
                return this.$store.dispatch("SWAL_MESSAGE", {
                    title: "",
                    message: "El Paciente ya fue recibido en Hospitalización"
                });
            }
            this.$refs.RevertirAlta.open(this.atencion.IdAtencion, this.evolucionActual.IdEvolucion)
            /*var comentario = prompt("Por favor, introduce un comentario para confirmar la operación:");

            if(comentario===null) return
            if(comentario.trim()==='') {
                this.$toast('error', 'Debe ingresar un comentario para revertir el alta')
                return
            }

            try {
                this.deleting = true
                const {data} = await axios.delete(`/emergencia/atenciones/${this.atencion.IdAtencion}/alta`, { data: { Motivo: comentario } })
                this.$toast('success', 'Se ha revertido el alta correctamente')
                this.$store.commit('emergencia/atencion/SET_ALTA', null)
                this.$store.commit('emergencia/atencion/UPDATE_EVOLUCION_SE_HOSPITALIZA',  { Id: this.evolucionActual.IdEvolucion, Valor: 'NO'})
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al revertir el alta')
            } finally {
                this.deleting = false
            }*/
        },

        generatePapeleta() {
            const url = `/emergencia/atenciones/${this.atencion.IdAtencion}/papeleta`
            window.open(url,'_blank');
        },

        generateEpicrisis() {
            const url = `/emergencia/atenciones/${this.atencion.IdAtencion}/epicrisis`
            window.open(url,'_blank');
        },

        generateInformeAlta() {
            const url = `/emergencia/atenciones/${this.atencion.IdAtencion}/informe-alta`
            window.open(url,'_blank');
        },

        printHistoria() {
            window.open(`/emergencia/atenciones/${this.atencion.IdAtencion}/historia`, '_blank')
        },

        printEvolucion(tipo='evolucion') {
            window.open(`/emergencia/evoluciones/${this.evolucionActual.IdEvolucion}/reporte?tipo=${tipo}`, '_blank')
        },

        printEnfermedadActual(IdEvolucion) {
            window.open(`/emergencia/evoluciones/${IdEvolucion}/reporteEnfermedad`, '_blank')
        },
    },



}
</script>

<style>

</style>