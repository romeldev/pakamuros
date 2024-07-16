<template>

    <v-dialog v-model="dialog" persistent scrollable width="540">
        <v-card>
            <v-card-title style="background: #842b5f;">
                <!-- <v-icon v-if="icon" left>{{ icon }}</v-icon> -->

                <span class="white--text">{{ title }}</span>
                <v-spacer></v-spacer>
                <v-btn @click="close()" icon class="white--text">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3" style="margin-top: 12px;">

                <v-row>
                    <!-- TipoDocumento -->
                    <v-col cols="12" sm="6">
                        <v-select dense outlined :items="meta.documentos" label="Doc.Identidad"
                            v-model="form.TipoDocumento" hide-details="auto" :error="form.errors.has('TipoDocumento')"
                            :error-messages="form.errors.get('TipoDocumento')"></v-select>
                    </v-col>
                    <!-- NroDocumento -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined label="NroDocumento" v-model="form.NroDocumento"
                            hide-details="auto" :error="form.errors.has('NroDocumento')"
                            :error-messages="form.errors.get('NroDocumento')" autofocus
                            @keyup.enter="getData()"></v-text-field>
                    </v-col>
                </v-row>

                <v-row no-gutters>
                    <v-col cols="12" class="mb-3 d-flex">
                        <v-spacer></v-spacer>
                        <v-btn small color="#842b5f" dark class="mt-3" @click="getData()" :loading="loading">
                            <v-icon left>mdi-magnify</v-icon>
                            Buscar
                        </v-btn>
                    </v-col>

                    <v-col cols="12" v-if="data.success">
                        <v-card class="mx-auto" max-width="500"
                            style="background-color: #f3f3f3; margin-bottom: 12px; margin-top: 5px;">
                            <v-list-item three-line>
                                <v-list-item-avatar tile size="120" height="160" color="grey">
                                    <v-img :src="`data:image/jpeg;base64,${data.data.imagen}`"></v-img>
                                </v-list-item-avatar>
                                <v-list-item-content>
                                    <div><strong class="color">CUI:</strong> {{ data.data.numero_dni }} - {{
        data.data.digito_verificacion }}</div>
                                    <div><strong class="color">Apellido Paterno:</strong> {{ data.data.apellido_paterno
        | capitalize }}</div>
                                    <div><strong class="color">Apellido Materno:</strong> {{ data.data.apellido_materno
        | capitalize }}</div>
                                    <div><strong class="color"> Nombres:</strong> {{ data.data.nombres | capitalize }}
                                    </div>
                                    <div><strong class="color">Sexo:</strong> {{ data.data.sexo == '1' ? 'Masculino' :
        'Femenino' }}</div>
                                    <div><strong class="color">Fecha Nacimiento:</strong> {{ data.data.fecha_naci }}
                                    </div>
                                    <div v-if="data.data.estado_civil == '1' | data.data.estado_civil == '2'"><strong
                                            class="color">Estado Civil:</strong> {{ data.data.estado_civil == '1' ?
        'Soltero(a)' : 'Casado(a)' }}</div>
                                </v-list-item-content>
                            </v-list-item>
                            <v-row style="padding-left: 12px;">
                                <v-col>
                                    <strong class="color">Nombre del Padre:</strong> {{ data.data.nombre_padre |
        capitalize }}
                                </v-col>
                                <v-col><strong class="color">Nombre de la Madre:</strong> {{ data.data.nombre_madre |
        capitalize }}
                                </v-col>

                            </v-row>
                            <v-col class="pb-1 pt-1">
                                DATOS DOMICILIO
                                <hr style="margin: 0px 0px 3px 0px;">
                            </v-col>
                            <v-row class="ml-1">
                                <v-col class="pb-1">
                                    <strong class="color">Departamento:</strong> {{ data.data.depa_domi | capitalize }}
                                </v-col>
                                <v-col class="pb-1"><strong class="color">Provincia:</strong> {{ data.data.prov_domi |
        capitalize }}
                                </v-col>

                            </v-row>
                            <v-row class="ml-1"> <v-col class="pt-0 pb-1"><strong class="color">Distrito:</strong>
                                    <label>{{ data.data.dist_domi | capitalize }}</label>
                                </v-col>

                            </v-row>
                            <v-col class="ml-1 pb-1 pt-0"><strong class="color">Dirección:</strong> {{
        data.data.direccion | capitalize }} {{ data.data.numero_direccion }} {{ data.data.etapa
        |
        capitalize }}
                            </v-col>
                            <v-col class="pb-1 pt-1 mt-0">
                                DATOS NACIMIENTO
                                <hr style="margin: 0px 0px 3px 0px;">
                            </v-col>
                            <v-row class="ml-1"> <v-col class="pb-1"><strong class="color">Departamento:</strong> {{
                                    data.data.depa_naci | capitalize}}
                                </v-col>
                                <v-col class="pb-1"><strong class="color">Provincia:</strong> {{ data.data.prov_naci |
                                    capitalize }}
                                </v-col>

                            </v-row>
                            <v-col class="pb-1 ml-1">
                                <strong class="color">Distrito:</strong> {{ data.data.dist_naci | capitalize }}
                            </v-col>

                            <v-card-actions>
                                <v-btn color="info" text @click="exportPdf(form.NroDocumento)">
                                    <v-icon left>mdi-printer</v-icon>
                                    IMPRIMIR
                                </v-btn>
                                <v-spacer></v-spacer>
                                <v-btn color="success" v-if="showSaveBtn && data.success" text @click="save()">
                                    <v-icon left>mdi-content-save-outline</v-icon>
                                    GUARDAR
                                </v-btn>
                            </v-card-actions>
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
        hideButtonAccept: { type: Boolean, default: false },
        showOpenBtn: { type: Boolean, default: false },
        showSaveBtn: { type: Boolean, default: false },
    },
    data() {
        return {
            icon: 'mdi-card-account-details',
            title: 'CONSULTA RENIEC',
            loading: false,
            dialog: false,
            data: {
                success: false,
                data: null
            },
            form: new Form({
                TipoDocumento: 1, //DNI
                NroDocumento: null,
            }),

            meta: {
                documentos: [],
                formatos: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            sisData: new Form({
                status: false,
                filiacion: null,
            }),


        }
    },

    mounted() {
        // this.openForm()
    },

    methods: {

        open() {
            this.form.clear()
            this.form.reset()
            this.sisData.reset()
            this.dialog = true
            !this.loadedMeta && this.getMeta()
        },

        close() {
            this.dialog = false
            this.form.clear()
            this.form.reset()
            this.sisData.reset()
            this.data = {}
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaConsultaFiliacionSis'
                }
                const { data } = await this.form.get('/common', { params })
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async getData() {
            this.data = {};
            try {
                this.sisData.status = false
                this.sisData.filiacion = null
                this.form.clear()
                this.loading = true
                const params = {
                    ...this.form.data(),
                }
                const { data } = await this.form.get('/buscar/consulta-reniec', { params })
                if (data.success) {
                    this.data = data
                    this.loading = false
                } else {
                    console.log(JSON.stringify(data));
                    this.$toast('warning', data.message)
                }
            } catch (error) {
                if (error.response && error.response.status != 422) {
                    this.$toast("error", error.message);
                }
                return null
            } finally {
                this.loading = false
            }
        },

        exportPdf(numeroDoc) {
            console.log('pdf::' + numeroDoc);
            window.open(`/buscar/consulta-reniec-pdf?NroDocumento=${numeroDoc}`, '_blank')
        },

        save() {
            this.$emit('success', this.data.data)
            this.close()
        }
    }
}
</script>

<style scoped>
.color {
    color: #707070;
}

v-avatar v-list-item__avatar rounded-0 v-avatar--tile grey {
    height: 160px !important;
    min-width: 120px;
    width: 120px;
}

/*.v-image__image, .v-image__placeholder {
    z-index: -1;
    position: absolute;
    top: 0;
    left: 0;
    width: 80%;
    height: 100%;
}*/
</style>
