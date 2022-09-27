<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="900"
    >
        <v-card>
            <v-card-title>
                <v-row>
                    <v-col cols="12" class="d-flex">
                        <v-icon v-if="icon" left>{{ icon }}</v-icon>
                        {{ title }}
                        <v-spacer></v-spacer>
                        <v-btn @click="closeForm()" icon>
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </v-col>
                    <v-col cols="12">
                        <v-row>
                            <!-- tipo_busqueda -->
                            <v-col cols="2" sm="6" md="4">
                                <v-select dense outlined clearable
                                    label="Buscar por:"
                                    :items="buscarOpciones"
                                    hide-details="auto"
                                    :error="this.form.errors.has('tipo_busqueda')"
                                    :error-messages="this.form.errors.get('tipo_busqueda')"
                                    v-model="form.tipo_busqueda"
                                    @change="changeBuscarPor()"
                                ></v-select>
                            </v-col>

                            <!-- numero_dni -->
                            <v-col cols="2" sm="6" md="4" v-if="form.tipo_busqueda=='dni' || form.tipo_busqueda=='sis_dni'">
                                <v-text-field dense outlined
                                    label="N° DNI"
                                    hide-details="auto"
                                    :error="this.form.errors.has('numero_dni')"
                                    :error-messages="this.form.errors.get('numero_dni')"
                                    v-model="form.numero_dni"
                                ></v-text-field>
                            </v-col>
                            <!-- numero_historia -->
                            <v-col cols="2" sm="6" md="4" v-if="form.tipo_busqueda=='historia'">
                                <v-text-field dense outlined
                                    label="N° Historia"
                                    hide-details="auto"
                                    :error="this.form.errors.has('numero_historia')"
                                    :error-messages="this.form.errors.get('numero_historia')"
                                    v-model="form.numero_historia"
                                ></v-text-field>
                            </v-col>
                            <!-- apellido_paterno -->
                            <v-col cols="2" sm="6" md="4" v-if="form.tipo_busqueda=='nombres_apellidos'">
                                <v-text-field dense outlined
                                    label="Ap.Paterno"
                                    hide-details="auto"
                                    :error="this.form.errors.has('apellido_paterno')"
                                    :error-messages="this.form.errors.get('apellido_paterno')"
                                    v-model="form.apellido_paterno"
                                ></v-text-field>
                            </v-col>
                            <!-- apellido_materno -->
                            <v-col cols="2" sm="6" md="4" v-if="form.tipo_busqueda=='nombres_apellidos'">
                                <v-text-field dense outlined
                                    label="Ap.Materno"
                                    hide-details="auto"
                                    :error="this.form.errors.has('apellido_materno')"
                                    :error-messages="this.form.errors.get('apellido_materno')"
                                    v-model="form.apellido_materno"
                                ></v-text-field>
                            </v-col>
                            <!-- primer_nombre -->
                            <v-col cols="2" sm="6" md="4" v-if="form.tipo_busqueda=='nombres_apellidos'">
                                <v-text-field dense outlined
                                    label="1er Nombre"
                                    hide-details="auto"
                                    :error="this.form.errors.has('primer_nombre')"
                                    :error-messages="this.form.errors.get('primer_nombre')"
                                    v-model="form.primer_nombre"
                                ></v-text-field>
                            </v-col>
                            <!-- segundo_nombre -->
                            <v-col cols="2" sm="6" md="4" v-if="form.tipo_busqueda=='nombres_apellidos'">
                                <v-text-field dense outlined
                                    label="2do Nombre"
                                    hide-details="auto"
                                    :error="this.form.errors.has('segundo_nombre')"
                                    :error-messages="this.form.errors.get('segundo_nombre')"
                                    v-model="form.segundo_nombre"
                                ></v-text-field>
                            </v-col>

                            <!-- afiliacion_tipo -->
                            <v-col cols="2" sm="6" md="4" v-if="form.tipo_busqueda=='sis'">
                                <v-select dense outlined
                                    :items="tiposFormatoSIS"
                                    label="Af.Tipo"
                                    hide-details="auto"
                                    :error="this.form.errors.has('afiliacion_tipo')"
                                    :error-messages="this.form.errors.get('afiliacion_tipo')"
                                    v-model="form.afiliacion_tipo"
                                ></v-select>
                            </v-col>
                            <!-- afiliacion_codigo -->
                            <v-col cols="2" sm="6" md="4" v-if="form.tipo_busqueda=='sis'">
                                <v-text-field dense outlined
                                    label="Af.Codigo"
                                    hide-details="auto"
                                    :error="this.form.errors.has('afiliacion_codigo')"
                                    :error-messages="this.form.errors.get('afiliacion_codigo')"
                                    v-model="form.afiliacion_codigo"
                                ></v-text-field>
                            </v-col>
                            <!-- afiliacion_formato -->
                            <v-col cols="2" sm="6" md="4" v-if="form.tipo_busqueda=='sis'">
                                <v-text-field dense outlined
                                    label="Af.Formato"
                                    hide-details="auto"
                                    :error="this.form.errors.has('afiliacion_formato')"
                                    :error-messages="this.form.errors.get('afiliacion_formato')"
                                    v-model="form.afiliacion_formato"
                                ></v-text-field>
                            </v-col>
                            <!-- afiliacion_contrato -->
                            <v-col cols="2" sm="6" md="4" v-if="form.tipo_busqueda=='sis'">
                                <v-text-field dense outlined
                                    label="Af.Numero"
                                    hide-details="auto"
                                    :error="this.form.errors.has('afiliacion_contrato')"
                                    :error-messages="this.form.errors.get('afiliacion_contrato')"
                                    v-model="form.afiliacion_contrato"
                                ></v-text-field>
                            </v-col>
                            <!-- afiliacion_correlativo -->
                            <v-col cols="2" sm="6" md="4" v-if="form.tipo_busqueda=='sis'">
                                <v-text-field dense outlined
                                    type="number"
                                    label="Af.Correlativo"
                                    hide-details="auto"
                                    :error="this.form.errors.has('afiliacion_correlativo')"
                                    :error-messages="this.form.errors.get('afiliacion_correlativo')"
                                    v-model="form.afiliacion_correlativo"
                                ></v-text-field>
                            </v-col>

                            <!-- actions -->
                            <v-col cols="2" sm="6" md="4">
                                <v-btn-toggle dense>
                                    <v-btn @click="searchPaciente()" :loading="loading">
                                        <v-icon>mdi-magnify</v-icon>
                                    </v-btn>
                                    <v-btn @click="clearBusqueda()" :disabled="loading">
                                        <v-icon>mdi-broom</v-icon>
                                    </v-btn>
                                </v-btn-toggle>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>
            </v-card-title>

            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <v-data-table dense
                            :headers="headers"
                            :items="results"
                            :loading="loading"
                            disable-filtering
                            disable-sort
                        >
                            <template v-slot:[`item.Nombre`]="{ item }" >
                                {{ `${item.ApellidoPaterno} ${item.ApellidoMaterno} ${item.PrimerNombre}` }}
                            </template>

                            <template v-slot:[`item.actions`]="{ item }" >
                                <v-btn icon @click="selectItem(item)" title="Seleccionar">
                                    <v-icon>mdi-cursor-pointer</v-icon>
                                </v-btn>
                            </template>

                        </v-data-table>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-cube',
            title: 'Buscar Paciente',
            dialog: false,
            loading: false,
            buscarOpciones: [
                { value: 'dni', text: 'DNI'},
                { value: 'historia', text: 'Historia'},
                { value: 'nombres_apellidos', text: 'Nombre y Apellidos'},
                { value: 'sis', text: 'SIS'},
                // { value: 'sis_dni', text: 'SIS (DNI)'},
            ],

            form: new Form({
                tipo_busqueda: 'dni',
                numero_dni: null,
                numero_historia: null,
                apellido_paterno: null,
                apellido_materno: null,
                primer_nombre: null,
                segundo_nombre: null,
                afiliacion_tipo: '7',
                afiliacion_codigo: 160,
                afiliacion_formato: 2,
                afiliacion_contrato: null,
                afiliacion_correlativo: null,
            }),

            results: [],

            tiposFormatoSIS: [],

            headers: [
                { value: 'actions', text: '' },
                { value: 'NroDocumento', text: 'Documento' },
                { value: 'Nombre', text: 'Nombre' },
                { value: 'FechaNacimiento', text: 'F.Nacimiento' },
            ],

        }
    },

    mounted() {
        this.getTiposFormatoSIS()
    },

    methods: {
        selectItem(item) {
            this.$emit('selected', {paciente: item, tipo_busqueda: this.form.tipo_busqueda})
        },

        openForm() {
            this.dialog = true
        },

        closeForm() {
            this.form.clear()
            this.dialog = false
        },

        changeBuscarPor() {
            const tmpTipoBusqueda = this.form.tipo_busqueda
            this.form.clear()
            this.form.reset()
            this.form.tipo_busqueda = tmpTipoBusqueda
        },

        clearBusqueda(){
            this.results = []
            this.form.clear()
            this.form.reset()
        },

        async searchPaciente() {
            try {
                this.results = []
                this.loading = true
                const params = {
                    ...this.form.data()
                }
                const { data } = await this.form.get('/buscar/paciente', {params})
                this.results = data.data
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async getTiposFormatoSIS() {
            try {
                const params = {
                    service: 'getTiposFormatoSIS'
                }
                const { data } = await this.form.get('/common', {params})
                this.tiposFormatoSIS = data.tipo_formatos.map(i => {
                    return {
                        value: i.lot_IdTablaSiasis,
                        text: `${i.lot_IdTablaSiasis} = ${i.tfrm_Descripcion} (${i.com_Descripcion})`
                    }
                })
            } catch (error) {
                console.warn(error.message)
            }
        }
    }
}
</script>

<style>

</style>
