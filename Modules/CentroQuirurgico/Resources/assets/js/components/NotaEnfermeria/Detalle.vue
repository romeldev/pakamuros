<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">

                <ul class="nav nav-tabs">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#tab1">S (Subjetivo)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab2">O (Objetivo)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab3">A (Apreciación)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab4">P (Plan - Med. Preanestésica)</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div id="tab1" class="tab-pane fade show active">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">S (Datos Subjetivos)</span>
                            <v-card-text>
                                <textarea rows="10"
                                    style="width: 100%; resize: vertical; background-color: white; border: 2px solid black; overflow-y: scroll;"
                                    label="Ingresar" v-model="form.DatosSubjetivos" hide-details="auto"
                                    :error="form.errors.has('DatosSubjetivos')"
                                    :error-messages="form.errors.get('DatosSubjetivos')">
                                </textarea>
                            </v-card-text>
                            <template>
                                <div v-if="validarbtnvereditar">
                                    <div class="d-flex justify-end">
                                        <v-btn class="flash" color="primary"
                                            @click="addRegSanitario('subjetivos')">Guardar</v-btn>
                                    </div>
                                </div>
                            </template>
                        </v-card>
                    </div>

                    <div id="tab2" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">O (Datos Objetivos)</span>
                            <v-card-text>
                                <textarea rows="10"
                                    style="width: 100%; resize: vertical; background-color: white; border: 2px solid black; overflow-y: scroll;"
                                    label="Ingresar" v-model="form.DatosObjetivos" hide-details="auto"
                                    :error="form.errors.has('DatosObjetivos')"
                                    :error-messages="form.errors.get('DatosObjetivos')">
                             </textarea>
                            </v-card-text>
                            <div class="d-flex justify-end" v-if="validarbtnvereditar">
                                <v-btn class="flash" color="primary"
                                    @click="addRegSanitario('objetivos')">Guardar</v-btn>
                            </div>
                        </v-card>
                    </div>
                    <div id="tab3" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">A (Apreciacion)</span>
                            <v-card-text>
                                <textarea rows="10"
                                    style="width: 100%; resize: vertical; background-color: white; border: 2px solid black; overflow-y: scroll;"
                                    label="Ingresar" v-model="form.Apreciacion" hide-details="auto"
                                    :error="form.errors.has('Apreciacion')"
                                    :error-messages="form.errors.get('Apreciacion')">
                             </textarea>
                            </v-card-text>
                            <div class="d-flex justify-end" v-if="validarbtnvereditar">
                                <v-btn class="flash" color="primary"
                                    @click="addRegSanitario('apreciacion')">Guardar</v-btn>
                            </div>
                        </v-card>
                    </div>
                    <div id="tab4" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">P (Plan - Med. Preanestésica)</span>
                            <v-card-text>
                                <textarea rows="10"
                                    style="width: 100%; resize: vertical; background-color: white; border: 2px solid black; overflow-y: scroll;"
                                    label="Ingresar" v-model="form.PlanPreanestesica" hide-details="auto"
                                    :error="form.errors.has('PlanPreanestesica')"
                                    :error-messages="form.errors.get('PlanPreanestesica')">
                             </textarea>
                            </v-card-text>
                            <div class="d-flex justify-end" v-if="validarbtnvereditar">
                                <v-btn class="flash" color="primary"
                                    @click="addRegSanitario('plan')">Guardar</v-btn>
                            </div>
                        </v-card>
                    </div>
                </div>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>
<script>

import { mapState } from 'vuex'
import moment from "moment";

export default {
    props: {
        atencion: { type: Object, default: () => { } },
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },
    data() {
        return {
            icon: 'notranslate mdi mdi-clipboard-edit-outline theme--light',
            title: 'APERTURA - NOTA DE INGRESO',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,
            apiResource: '/cqx/notas-quirurgico',
            validarbtnvereditar: null,
            form: new Form({
                FechaApertura: null,
                IdResponsable: null,
                DatosSubjetivos: null,
                DatosObjetivos: null,
                IdNota: null,
                IdAtencion: null,
                Apreciacion: null,
                PlanPreanestesica: null,
            }),
            index: null,
            action: null,

        }
    },
    computed: {
        ...mapState({
            triajeValoresNormales: state => state.repo.maestras.triajeValoresNormales,
          //  atencion: (state) => state.cqx.atencion.data,

            estancia: (state) => state.cqx.atencion.atencion?.EstanciaActual || {},
            estancias: (state) => state.cqx.atencion.atencion.Estancias,
            emerHosp: (state) => state.cqx.atencion.atencion.EmerHosp,
        }),


        loadingForm() {
            return (this.loadingMeta || this.loading);
        },
    },
    mounted() {
    },

    methods: {

        clearFilter() {
            this.form.reset();
            this.getData();
        },
        async cerrarnotaenfermeria() {
            // console.log('Holacerrar')
            // console.log('DescripcionEvol:', this.form);
            if (!this.form.DatosSubjetivos) {
                this.$toast('error', 'Registrar Datos Subjetivos');
                return;
            }
            this.$emit('click:crud', {
                action: 'cerrarnota',
                item: this.currentItem,
                index: this.currentIndex,
                mensaje: 'Desea cerrar una nota de enfermería del paciente'
            })
            this.close()
        },

        async addRegSanitario(tipo) {
          //  console.log('tipotipo===>', tipo)
            if (tipo == 'subjetivos') {
                this.saveSubjetivo();
            }
            if (tipo == 'objetivos') {
                this.saveobjetivos();
            }
            if (tipo == 'apreciacion') {
                this.saveapreciacion();
            }
            if (tipo == 'plan') {
                this.saveplan();
            }


        },
        editDescripcion(tipo, item) {
            // console.log('tipotipoeditar===>', tipo)
            // console.log('itemeditar===>', item)
        },


        async saveSubjetivo() {
            let txtDatosSubjetivos = this.form.DatosSubjetivos;
            let idnota = this.form.IdNota;
            let campo = 'DatosSubjetivos';
          //  console.log('datossubjetivos', txtDatosSubjetivos)
            try {
                let response = await axios.post(`/cqx/actualizar_notas_null/${idnota}`,
                    {
                        DatosSubjetivos: txtDatosSubjetivos,
                        campo: campo
                    }
                );
            //    console.log('responseresponseresponse===>', response);
                (response.data.msms == 'success')
                this.$toast('success', 'Datos Subjetivos Registrado!')
                this.$emit('submited', { action: this.action, item: { idnota, txtDatosSubjetivos }, index: this.index });
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        async saveobjetivos() {
            let txtDatosObjetivos = this.form.DatosObjetivos;
            let idnota = this.form.IdNota;
            let campo = 'DatosObjetivos';
            try {
                let response = await axios.post(`/cqx/actualizar_notasdatossubjetivos_null/${idnota}`,
                    {
                        DatosObjetivos: txtDatosObjetivos,
                        campo: campo
                    }
                );
             //   console.log('responseresponseresponse===>', response);
                (response.data.msms == 'success')
                this.$toast('success', 'Datos Subjetivos Registrado!')
                this.$emit('submited', { action: this.action, item: { idnota, txtDatosObjetivos }, index: this.index });
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        async saveapreciacion() {
            let txtapreciacion = this.form.Apreciacion;
            let idnota = this.form.IdNota;
            let campo = 'Apreciacion';
            try {
                let response = await axios.post(`/cqx/actualizar_apreciacion_null/${idnota}`,
                    {
                        Apreciacion: txtapreciacion,
                        campo: campo
                    }
                );
              //  console.log('responseresponseresponse===>', response);
                (response.data.msms == 'success')
                this.$toast('success', 'Apreciacion Registrado!')
                this.$emit('submited', { action: this.action, item: { idnota, txtapreciacion }, index: this.index });
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        async saveplan() {
            let txtplan = this.form.PlanPreanestesica;
            let idnota = this.form.IdNota;
            let campo = 'PlanPreanestesica';
            try {
                let response = await axios.post(`/cqx/actualizar_plan_null/${idnota}`,
                    {
                        PlanPreanestesica: txtplan,
                        campo: campo
                    }
                );
             //   console.log('responseresponseresponse===>', response);
                (response.data.msms == 'success')
                this.$toast('success', 'Plan preanestesica Registrado!')
                this.$emit('submited', { action: this.action, item: { idnota, txtplan }, index: this.index });
            } catch (error) {
                this.$toast2('error', error)
            }
        },



        async open2({ action = 'create', item = null, index = null, mensaje }) {
            this.currentAction = action;
            this.currentItem = item;
            this.currentIndex = index;
            this.currentMessage = mensaje;
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            if (action === 'edit') {
                this.validarbtnvereditar = true
            } else {
                this.validarbtnvereditar = false
            }
           // console.log('editoooooo==>', item.IdResponsable)
            this.form.FechaApertura = item.FechaApertura
            this.form.DatosSubjetivos = item.DatosSubjetivos;
            this.form.DatosObjetivos = item.DatosObjetivos;
            this.form.Apreciacion = item.Apreciacion;
            this.form.PlanPreanestesica = item.PlanPreanestesica;
            this.form.IdResponsable = item.IdResponsable;
            this.form.IdNota = item.IdNota
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
            this.ingreso = {}
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdNota}`
                const { data } = await this.form.submit(method, url)
                // return
                if (this.action == 'create') {
                    this.$toast('success', 'Notas Registradas!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Notas  Actualizados!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'delete') {
                    this.$toast('info', 'Notas Eliminados!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.index })
                }
                this.$emit('submited', { item: data.data })
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    },
}

</script>

<style scoped>
.reg-sanitario-item {
    display: flex;
    align-items: center;
    /* Vertically align content */
    grid-template-columns: 1fr auto auto;
    /* Define column widths */
}

.reg-sanitario-item v-label {
    font-family: monospace;
    /* Fixed-width font for consistent spacing */
    display: inline-block;

    &::after {
        content: "-";
        margin-left: 0.3em;
        /* Adjust spacing as needed */
        display: none;
        /* Initially hidden */
    }

    &::after {
        display: inline-block;
    }

    &:nth-child(3n)::after {
        display: none;
    }
}

.contenedor-flex {
    display: flex;
    /* Opcional: agrega espacio entre elementos */
    justify-content: space-around;
    /* Distribuye con espacio alrededor */
    align-items: center;
    /* Alinea verticalmente al centro */
}

.fecha {
    margin-right: 83px;
    /* Ajusta el valor según necesites */
}

.descripcion {
    margin-left: 83px;
    /* Ajusta el valor según necesites */
}

.fechaEva {
    margin-right: 83px;
    /* Ajusta el valor según necesites */
}

.descripcionEva {
    margin-left: 83px;
    /* Ajusta el valor según necesites */
}

.descripcionAnalisis {
    margin-left: 8px;
    /* Ajusta el valor según necesites */
}

.fecha-field {
    width: 150px;
    /* Ajusta este valor según sea necesario */
    flex-shrink: 0;


}

.descripcion-field {
    flex-grow: 1;
    margin-left: 0;

}

.v-input__control {
    margin: 0 !important;
    /* Asegura que no haya márgenes adicionales */
}

.v-input__slot {
    margin: 0 !important;
    /* Asegura que no haya márgenes adicionales */
    padding: 0 !important;
    /* Asegura que no haya padding adicional */
    align-items: center;
    /* Centra verticalmente el contenido del input */
}

.v-text-field__details {
    display: none;
    /* Oculta los detalles para evitar desalineaciones */
}

.flash {
    animation: flash-animation 1s infinite;
}

/* Estilo base para todas las pestañas */
.nav-tabs .nav-item .nav-link {
    background-color: #e2cf26;
    /* Color rosa bebé */
    color: #ffffff;
    /* Color blanco para el texto */
    border: 1px solid #ffffff;
    /* Borde blanco */
    border-bottom-color: transparent;
    /* Para evitar doble línea inferior */
    border-radius: 0;
    /* Opcional: quita bordes redondeados */
    padding: 10px 20px;
    /* Espaciado interno */
    box-shadow: 0px 3px 3px rgba(0, 0, 0, 0.1);
    /* Sombra suave */
}

/* Estilo para pestaña activa */
.nav-tabs .nav-item .nav-link.active {
    background-color: #ffffff;
    /* Color de fondo blanco */
    color: #6E7B8B;
    /* Color rosa bebé para el texto */
    border: 1px solid #ffffff;
    /* Borde blanco */
    border-bottom-color: transparent;
    /* Para evitar doble línea inferior */
    box-shadow: 0px 6px 6px rgba(0, 0, 0, 0.1);
    /* Sombra más pronunciada */
}

@keyframes flash-animation {

    0%,
    100% {
        opacity: 1;
    }

    50% {
        opacity: 0;
    }
}
</style>
