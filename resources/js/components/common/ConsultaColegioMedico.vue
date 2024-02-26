<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="500"
    >
        <v-card >
            <v-card-title style="background: #D39806;">
                <!-- <v-icon v-if="icon" left>{{ icon }}</v-icon> -->
                
                <span class="white--text">{{ title }}</span>
                <v-spacer></v-spacer>
                <v-btn @click="close()" icon class="white--text">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>

            <v-card-text class="pt-3">
                <v-row>
                    <!-- TipoConsulta -->
                    <v-col cols="12">
                        <v-select dense outlined
                            :items="tiposConsulta"
                            label="Tipo Consulta"
                            v-model="form.TipoConsulta"
                            hide-details="auto"
                            :error="form.errors.has('TipoConsulta')"
                            :error-messages="form.errors.get('TipoConsulta')"
                            @change="changeTipoConsulta"
                            disabled
                        ></v-select>
                    </v-col>
                    <!-- NroColegiatura -->
                    <v-col cols="12" v-if="form.TipoConsulta=='NroColegiatura'">
                        <v-text-field dense outlined
                            label="N° Colegiatura"
                            v-model="form.NroColegiatura"
                            hide-details="auto"
                            :error="form.errors.has('NroColegiatura')"
                            :error-messages="form.errors.get('NroColegiatura')"
                            autofocus
                        ></v-text-field>
                    </v-col>
                    <!-- ApellidoPaterno -->
                    <v-col cols="12" sm="4" v-if="form.TipoConsulta=='ApellidosNombres'">
                        <v-text-field dense outlined
                            label="A.Paterno"
                            v-model="form.ApellidoPaterno"
                            hide-details="auto"
                            :error="form.errors.has('ApellidoPaterno')"
                            :error-messages="form.errors.get('ApellidoPaterno')"
                            autofocus
                        ></v-text-field>
                    </v-col>
                    <!-- ApellidoMaterno -->
                    <v-col cols="12" sm="4" v-if="form.TipoConsulta=='ApellidosNombres'">
                        <v-text-field dense outlined
                            label="A.Materno"
                            v-model="form.ApellidoMaterno"
                            hide-details="auto"
                            :error="form.errors.has('ApellidoMaterno')"
                            :error-messages="form.errors.get('ApellidoMaterno')"
                        ></v-text-field>
                    </v-col>
                    <!-- Nombres -->
                    <v-col cols="12" sm="4" v-if="form.TipoConsulta=='ApellidosNombres'">
                        <v-text-field dense outlined
                            label="Nombres"
                            v-model="form.Nombres"
                            hide-details="auto"
                            :error="form.errors.has('Nombres')"
                            :error-messages="form.errors.get('Nombres')"
                        ></v-text-field>
                    </v-col>

                    <!-- CodigoEstab -->
                    <v-col cols="12" class="text-right py-0">
                        <v-btn color="#339DBF" dark @click="getData()" :loading="loading" small>
                            <v-icon left>mdi-magnify</v-icon>
                            Buscar
                        </v-btn>
                    </v-col>
                    <v-col cols="12">

                        <v-card v-for="(item, key) in items" :key="key" outlined>

                            <v-row>
                                <v-col cols="12" sm="8">
                                    <v-card-text>
                                        <span class="font-weight-bold">
                                            {{  fullname(item) }}
                                        </span>
                                        <br>

                                        <span class="text-caption">
                                            {{ item.detalle.consejo_regional }} 
                                        </span>
                                        <br>
                                      
                                        <span>
                                            Condición: {{ item.detalle.condicion }}
                                        </span>
                                        <br>

                                        <span>
                                            Colegiatura: {{ item.detalle.cmp }}
                                            <v-btn small icon @click="selectMedico(item)" class="ml-2">
                                                <v-icon>mdi-cursor-pointer</v-icon>
                                            </v-btn>
                                        </span>
                                        <br>

                                    </v-card-text>
                                </v-col>
                                <v-col cols="12" sm="4">
                                    <v-card class="my-2 mx-auto" width="90px">
                                        <img :src="`https://200.48.13.39/conoce_a_tu_medico/${item.detalle.foto}`" alt="" width="100%">
                                    </v-card>
                                </v-col>

                                <v-col cols="12" class="pt-0">
                                    <v-data-table dense
                                        :headers="headers"
                                        :items="item.detalle.especialidades"
                                        :loading="loading"
                                        disable-sort
                                        disable-filtering
                                        disable-pagination
                                        hide-default-footer
                                        mobile-breakpoint="0"
                                    >
                                        <template v-slot:[`item.actions`]="data" >
                                            <v-btn icon @click="selectEspecialidad(item, data.item)" title="Seleccionar especialidad">
                                                <v-icon>mdi-cursor-pointer</v-icon>
                                            </v-btn>
                                        </template>
                                    </v-data-table>
                                </v-col>
                            </v-row>
                        </v-card>
                    </v-col>

                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {

    props: {
        canSelect: {
            type: Boolean,
            default: false
        },

        closeOnSelect: {
            type: Boolean,
            default: true
        },
    },

    data() {
        return {
            icon: 'mdi-magnify',
            title: 'CONSULTA - COLEGIO MÉDICO',
            apiResource: '/common/search/colegio-medico',
            apiCommon: '/refcon/common?service=getMetaConsultaReferenciaForm',
            loading: false,
            dialog: false,
            form: new Form({
                TipoConsulta: 'NroColegiatura', // 'NroColegiatura', 'ApellidosNombres'
                // NroColegiatura: '070962',
                NroColegiatura: null,
                ApellidoPaterno: null,
                ApellidoMaterno: null,
                Nombres: null,
            }),

            tiposConsulta: [
                { text: 'Nro. Colegiatura', value: 'NroColegiatura' },
                { text: 'Apellidos y Nombres', value: 'ApellidosNombres' },
            ],

            items: null,

            headers: [
                { text: 'Registro', value: 'registro' },
                { text: 'Tipo', value: 'tipo' },
                { text: 'Codigo', value: 'codigo' },
                { text: 'Fecha', value: 'fecha' },
                { text: '', value: 'actions' },
            ],
        }
    },

    methods: {
        selectEspecialidad(colegiatura, especialidad) {
            console.log(colegiatura, especialidad)
        },

        fullname(item) {
            return [item.apellido_paterno, item.apellido_materno, item.nombres].join(' ')
        },

        changeTipoConsulta() {
            if(this.form.TipoConsulta=='NroColegiatura'){
                this.form.ApellidoPaterno = null
                this.form.ApellidoMaterno = null
                this.form.Nombres = null
            }else {
                this.form.NroColegiatura = null
            }
        },

        onSelect(referencia) {
            this.$emit('click:select', referencia)
            if(this.closeOnSelect) this.close()
        },

        async open(payload=null) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getData() {
            try {
                this.loading = true
                this.items = []
                const params = {
                    ...this.form.data()
                }
                const {data} = await this.form.post(this.apiResource, {params})

                if(data.success){
                    this.$toast('success', data.message)
                    this.items = data.data
                }else {
                    this.$toast('warning', data.message)
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const {data} = await this.form.get(this.apiCommon)
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },

    }
}
</script>

<style>

</style>
