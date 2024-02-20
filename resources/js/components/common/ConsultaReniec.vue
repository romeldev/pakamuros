<template>

    <v-dialog
    v-model="dialog"
    persistent
    scrollable
    width="500"
    >
    <v-card>
        <v-card-title style="background: #7e0047;">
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
                    <v-select dense outlined
                        :items="meta.documentos"
                        label="Doc.Identidad"
                        v-model="form.TipoDocumento"
                        hide-details="auto"
                        :error="form.errors.has('TipoDocumento')"
                        :error-messages="form.errors.get('TipoDocumento')"
                    ></v-select>
                </v-col>
                <!-- NroDocumento -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="NroDocumento"
                        v-model="form.NroDocumento"
                        hide-details="auto"
                        :error="form.errors.has('NroDocumento')"
                        :error-messages="form.errors.get('NroDocumento')"
                        autofocus
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
            </v-row>

            <v-row no-gutters>
                <v-col cols="12" class="mb-3 d-flex">
                    <v-spacer></v-spacer>
                    <v-btn small color="#7e0047" dark class="mt-3" @click="getData()" :loading="loading">
                        <v-icon left>mdi-magnify</v-icon>
                        Buscar
                    </v-btn>
                </v-col>

                <!--v-col cols="12">
                    <v-card
                        class="mx-auto"
                        max-width="500"
                        outlined
                    >
                        <v-list-item three-line>
                            <v-list-item-avatar
                            tile
                            size="120"
                            color="grey"
                            >
                                <v-img
                                    height="250"
                                    src="/img/avatar3.png"
                                ></v-img>
                            </v-list-item-avatar>
                        <v-list-item-content>
                            <div>
                                Nombres:
                            </div>
                            <div>Apellido Paterno:</div>
                            <div>Apellido Materno:</div>
                            <div>Sexo:</div>
                            <div>Fecha Nacimiento:</div>
                            <div>N° Documento:</div>

                        </v-list-item-content>

                        
                        </v-list-item>

                        <v-card-actions>
                        </v-card-actions>
                    </v-card>
                </v-col-->
            </v-row>
        </v-card-text>

    </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        ShowOpenBtn: {
            type: Boolean,
            default: false
        },
        HideButtonAccept: {
            type: Boolean,
            default: false
        },
    },

    data() {
        return {
            icon: 'mdi-card-account-details',
            title: 'CONSULTA RENIEC',
            loading: false,
            dialog: false,
            data: [],
            form: new Form({
                TipoBusqueda: 'PorDocumento', // PorFiliacion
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

    computed: {
       /* _filiacion() {
            if(this.sisData.status){
                const filiacion = this.sisData.filiacion
                return {
                    'Apellido Paterno': filiacion.Paterno,
                    'Apellido Materno': filiacion.Materno,
                    'Nombres': [filiacion.Pnombre, filiacion.Onombres].join(' ').trim(),
                    'Fecha Nacimiento': this.$moment(filiacion.Fnacimiento).format('DD/MM/YYYY'),
                    'Sexo': filiacion.Genero==1? 'Masculino': 'Femenino',
                    'Establecimiento': [filiacion.DescEESSUbigeo, '-', filiacion.CodigoEstablAdscripcion].join(' '),
                    'Seguro': [filiacion.AfiliacionDisa, filiacion.AfiliacionTipoFormato, filiacion.AfiliacionNroFormato].join(' - '),
                    'IdSiasis': filiacion.idSiasis,
                    'Codigo': filiacion.Codigo,
                    'Fecha Afiliacion': this.$moment(filiacion.AfiliacionFecha).format('DD/MM/YYYY'),
                }
            }else{
                return {}
            }
        },

        hasFiliacion() {
            return !!this._filiacion.IdSiasis
        }*/
    },

    methods: {



        clickAccept() {
            this.$emit('click:accept', this.sisData.data())
        },

        changeTipoBusqueda() {
            const TipoBusquedaTmp = this.form.TipoBusqueda
            this.form.reset()
            this.form.clear()
            this.form.TipoBusqueda = TipoBusquedaTmp
        },

        // deprecated
        openForm() {
            this.open()
        },
        // deprecated
        closeForm() {
            this.close()
        },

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
            this.seguro = {}
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaConsultaFiliacionSis'
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async getData() {
            try {
                this.sisData.status = false
                this.sisData.filiacion = null
                this.form.clear()
                this.loading = true
                const params = {
                    ...this.form.data(),
                }
                const {data} = await this.form.get('/buscar/consulta-reniec', {params})

                console.log(JSON.stringify(data.data));
                //this.sisData.fill(data)
                if(data.success) {
                    this.data = data.data
                }else{
                    this.$toast('warning', data.message)
                }

                //return data.status? data.filiacion: null*/
            } catch (error) {
                this.$toast('error', error.message)
                return null
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style  scoped>
    .v-radio >>> label {
        margin-bottom: 0px;
    }

    .check-local >>> label {
        margin-bottom: 0px;
    }

</style>>
