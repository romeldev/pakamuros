<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b><v-icon size="20">{{icon}}</v-icon>&nbsp;{{ title }} {{ this.form.IdPrescripcion?? ''}}</b>

            <v-spacer></v-spacer>
            
            <v-menu
                v-if="!readonly"
                offset-y
                >
                <template v-slot:activator="{ attrs, on }">
                    <v-btn
                    rounded
                    x-small
                    color="teal darken-1"
                    class="white--text ml-2"
                    v-bind="attrs"
                    v-on="on"
                    >
                    Obtener datos de Receta
                    </v-btn>
                </template>

                <v-list dense>
                    <v-list-item
                        v-for="item in recetas"
                        :key="item.Codigo"
                        @click="selectReceta(item)"
                        link
                    >
                        <v-list-item-title class="mt-n2">
                            {{`${item.Codigo} - ${item.Fecha}` }}
                            <v-badge
                                class="mr-3"
                                overlap
                                color="green"
                                :content="item.Count.Medicamento"
                                >|
                                <v-icon> mdi-medical-bag</v-icon>
                            </v-badge>
                            <v-chip
                                v-if="item.IdTipoRecetaAtencion == RAPIDA"
                                x-small
                                class="m-0"
                                color="orange"
                                outlined
                                >
                                Rápida
                            </v-chip>
                        </v-list-item-title>
                    </v-list-item>
                </v-list>
            </v-menu>
            <BtnViewPrescripcion v-if="IdEvolucion" :IdEvolucion="IdEvolucion" />
            <!--v-btn
                v-if="IdEvolucion"
                @click="printPrescripcion()"
                title="Imprimir prescripcion"
                class="info ml-2"
                x-small
            >
                <v-icon left>mdi-file-eye-outline</v-icon>
                Prescripción
            </v-btn-->
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pt-3">
            <v-row>
                <v-col cols="12">

                    <v-textarea-list
                        v-if="readonly"
                        v-model="form.Prescripcion"
                        :readonly="readonly"
                        firstword="Dieta: "
                        :error="form.errors.has('Prescripcion')"
                        :error-messages="form.errors.get('Prescripcion')"
                    ></v-textarea-list>

                    <template v-else>
                        <v-textarea
                            ref="textArea"
                            v-if="isTextareaActive"
                            v-model="form.Prescripcion"
                            solo
                            rows="10"
                            hide-details="auto"
                            @blur="handleBlur" 
                            :readonly="readonly"
                        ></v-textarea><!-- mouseleave -->

                        <div v-else @focusin="handleFocus">
                            <v-textarea-list
                                v-model="form.Prescripcion"
                                :readonly="readonly"
                                firstword="Dieta: "
                                :error="form.errors.has('Prescripcion')"
                                :error-messages="form.errors.get('Prescripcion')"
                            ></v-textarea-list>
                        </div>
                    </template>
                    
                </v-col>
                <v-col cols="12" class="d-flex justify-end pt-0">
                    <v-btn color="primary" dark small
                        @click="onSubmit()"
                        v-if="!readonly"
                        :loading="saving"
                    >Guardar
                    </v-btn>
                </v-col>           
            </v-row>
            
        </v-card-text>
    </v-card>
</template>

<script>
import BtnViewPrescripcion from './BtnViewPrescripcion.vue';

export default {
    props: {
        readonly: { type: Boolean, default: false },
        IdEvolucion: { type: Number },
        evoluciones: { type: Array, default: () => [] },
    },
    components:{
        BtnViewPrescripcion,
    },

    data() {
        return {
            icon: 'mdi-prescription',
            title: 'INDICACIONES',
            saving: false,
            form: new Form({
                IdEvolucion: null,
                Prescripcion: null,
            }),
            isTextareaActive: false,
            RAPIDA: 3
        }
    },

    computed: {
        action() {
            return this.form.IdPrescripcion ? 'edit' : 'create'
        },

        evolucionActual(){
            return this.evoluciones.find(evolucion =>evolucion.IdEvolucion == this.IdEvolucion)
        },

        recetas(){
            return this.evolucionActual.RecetasFarm
                        .filter(receta =>receta.Detalles.some(detalle => detalle.TipoProducto == '0'))        
                        .map(receta =>({
                            Codigo: receta.IdReceta,
                            Fecha: this.$moment(receta.Fecha).format('DD/MM/YYYY HH:mm'),
                            IdTipoRecetaAtencion: receta.IdTipoRecetaAtencion,
                            Detalles: receta.Detalles,
                            //CountMed: receta.Detalles.filter(det => det.TipoProducto=='0').length,
                            Count: receta.Detalles.reduce((count,det)=>{
                                if(det.TipoProducto == '0'){
                                    count.Medicamento += 1
                                }else count.Insumo += 1

                                return count
                            },{ Medicamento: 0, Insumo: 0})
                        }))
        }
    },

    methods: {

        setData(IdEvolucion, Prescripcion) {
            this.form.IdEvolucion = IdEvolucion
            this.form.Prescripcion = Prescripcion
        },

        clearForm() {
            this.form.clear()
            this.form.reset()
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = 'PUT'
                const url = `/emergencia/evoluciones/${this.IdEvolucion}/prescripcion`
                const {data} = await this.form.submit(method, url)
                this.$toast('success', 'Datos guardados!')

                // this.$store.commit('emergencia/evo/SET_PRESCRIPCION', data.data)
                this.$store.commit('emergencia/atencion/SET_PRESCRIPCION', {
                    IdEvolucion: this.IdEvolucion,
                    Prescripcion: data.data,
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        selectReceta(item){
            item.Detalles.forEach(receta => {
                if(receta.TipoProducto == '0'){
                    this.form.Prescripcion += '\n'+receta.Indicacion;
                }
            });            
        },

        handleFocus(){
            this.isTextareaActive = true
            this.$nextTick(() => {
                this.$refs.textArea.focus()
            });
        },

        handleBlur() {
            this.isTextareaActive = false
        },

        /*printPrescripcion(tipo='evolucion') {
            window.open(`/emergencia/evoluciones/${this.form.IdEvolucion}/reporte-prescripcion`, '_blank')
        },*/
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;
        padding: 0 5px;
        /* text-align-last:center !important; */
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 0 0 2px 0!important;
        border-color: red !important
    }
    .v-textarea {
        font-size: 14px;
    }
    .v-icon {
        font-size: 20px;
    }
</style>
