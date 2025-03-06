<template>

    <div>
        <v-btn color="info" x-small rounded outlined
            @click="openForm()"
            :loading="loading"
            v-if="ShowOpenBtn"
            :disabled="readonly"
        >
            <v-icon small>mdi-magnify</v-icon>SIS
        </v-btn>
        <v-dialog
            v-model="dialog"
            persistent
            scrollable
            width="500"
            :fullscreen="$vuetify.breakpoint.xsOnly"
        >
            <v-card class="overflow-hidden">
                <v-app-bar
                    absolute
                    color="#00659C"
                    dark
                    height="80"
                >
                    <template v-slot:img="{ props }">
                        <v-img
                            v-bind="props"
                            gradient="to top right, rgba(0, 101, 156,.7), rgba(0, 74, 114,.7)"
                        ></v-img>
                    </template>

                    <v-app-bar-title>{{ title }}</v-app-bar-title>

                    <!-- <template #img>
                        <img :src="baner" alt="CONSULTA SIS" width="100%" height="80">
                    </template> -->

                    <v-spacer></v-spacer>
                    <v-btn icon @click="close()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-app-bar>

                <!-- <v-card-title>
                    <v-icon v-if="icon" left>{{ icon }}</v-icon>
                    {{ title }}
                    <v-spacer></v-spacer>
                    <v-btn @click="closeForm()" icon>
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title> -->
                <v-card-text class="pt-3" style="margin-top:80px">
                    <v-row>
                        <v-col cols="12">
                            <v-radio-group row dense
                                v-model="form.TipoBusqueda"
                                hide-details="auto"
                                :error="form.errors.has('TipoBusqueda')"
                                :error-messages="form.errors.get('TipoBusqueda')"
                                @change="changeTipoBusqueda"
                            >
                                <v-radio
                                    label="Por Documento"
                                    value="PorDocumento"
                                    :error="form.errors.has('PorDocumento')"
                                    :error-messages="form.errors.get('PorDocumento')"
                                ></v-radio>
                                <v-radio
                                    label="Por Filiación"
                                    value="PorFiliacion"
                                    :error="form.errors.has('PorFiliacion')"
                                    :error-messages="form.errors.get('PorFiliacion')"
                                ></v-radio>
                            </v-radio-group>
                        </v-col>
                    </v-row>

                    <v-row v-show="form.TipoBusqueda=='PorDocumento'">
                        <!-- TipoDocumento -->
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.documentos"
                                label="Tipo Documento"
                                v-model="form.TipoDocumento"
                                hide-details="auto"
                                :error="form.errors.has('TipoDocumento')"
                                :error-messages="form.errors.get('TipoDocumento')"
                            ></v-select>
                        </v-col>
                        <!-- NroDocumento -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined clearable
                                label="N° Documento"
                                v-model="form.NroDocumento"
                                hide-details="auto"
                                :error="form.errors.has('NroDocumento')"
                                :error-messages="form.errors.get('NroDocumento')"
                                autofocus
                                @keyup.enter="getData()"
                            ></v-text-field>
                        </v-col>
                    </v-row>

                    <v-row v-show="form.TipoBusqueda=='PorFiliacion'">
                        <!-- Tabla -->
                        <!-- <v-col cols="12">
                            <v-select dense outlined
                                :items="meta.formatos"
                                label="Tabla"
                                v-model="form.Tabla"
                                hide-details="auto"
                                :error="form.errors.has('Tabla')"
                                :error-messages="form.errors.get('Tabla')"
                            ></v-select>
                        </v-col> -->

                        <!-- TipoFormato -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                type="search" clearable
                                label="Tipo Formato*"
                                v-model="form.TipoFormato"
                                hide-details="auto"
                                :error="form.errors.has('TipoFormato')"
                                :error-messages="form.errors.get('TipoFormato')"
                                @keyup.enter="getData()"
                            ></v-text-field>
                        </v-col>

                        <!-- NroContrato -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="N° Contrato*" clearable
                                v-model="form.NroContrato"
                                hide-details="auto"
                                :error="form.errors.has('NroContrato')"
                                :error-messages="form.errors.get('NroContrato')"
                                @keyup.enter="getData()"
                            ></v-text-field>
                        </v-col>
                        <!-- Correlativo -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="Correlativo" clearable
                                v-model="form.Correlativo"
                                hide-details="auto"
                                :error="form.errors.has('Correlativo')"
                                :error-messages="form.errors.get('Correlativo')"
                                @keyup.enter="getData()"
                            ></v-text-field>
                        </v-col>
                        <!-- Disa -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                type="search" clearable
                                label="Disa"
                                v-model="form.Disa"
                                hide-details="auto"
                                :error="form.errors.has('Disa')"
                                :error-messages="form.errors.get('Disa')"
                                @keyup.enter="getData()"
                            ></v-text-field>
                        </v-col>
                    </v-row>

                    <v-row no-gutters>
                        <v-col cols="12" class="mb-3 d-flex">
                            <v-spacer></v-spacer>
                            <v-btn small color="#00659C" dark class="mt-3" @click="getData()" :loading="loading">
                                <v-icon left>mdi-magnify</v-icon>
                                Buscar
                            </v-btn>
                        </v-col>

                        <v-col cols="12">
                            <v-card outlined :loading="loading" :color="seguro.CodigoEstablAdscripcion==null? '': (seguro.CodigoEstablAdscripcion=='04210'?'blue lighten-5': 'red lighten-5')">
                                <v-card-text>
                                    <table width="100%">
                                        <tr>
                                            <th colspan="2">DATOS PERSONALES</th>
                                        </tr>
                                        <tr>
                                            <td>Apellidos y Nombres</td>
                                            <td>{{ seguro.ApellidosNombres }}</td>
                                        </tr>
                                        <tr>
                                            <td>Documento</td>
                                            <td>{{ `${seguro.DocumentoTipoText||''} ${seguro.DocumentoNumero||''}` }}</td>
                                        </tr>

                                        <tr>
                                            <th colspan="2">DATOS DEL SEGURO</th>
                                        </tr>
                                        <tr>
                                            <td>N° de afiliacion</td>
                                            <td>{{ seguro.NroAfiliacion }}</td>
                                        </tr>
                                        <tr>
                                            <td>Fecha de afiliación</td>
                                            <td>{{ seguro.AfiliacionFecha? this.$moment(seguro.AfiliacionFecha).format('DD/MM/YYYY'): '' }}</td>
                                        </tr>
                                        <tr>
                                            <td>EESS</td>
                                            <td>
                                                {{ seguro.CodigoEstablAdscripcion? `(RENAES: ${seguro.CodigoEstablAdscripcion})`: '' }}
                                                {{ seguro.Establecimiento }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Ubicacion del EESS</td>
                                            <td>{{ seguro.DescEESSUbigeo }}</td>
                                        </tr>

                                        <tr>
                                            <td>
                                                Estado:
                                                <span v-if="seguro.IdSiaSis">
                                                    <v-chip x-small color="success" v-if="seguro.Estado">Activo</v-chip>
                                                    <v-chip x-small color="error" v-else>Deshabilitado</v-chip>
                                                </span>
                                            </td>
                                            <td>
                                                F.Caducidad: {{ seguro.FechaCaducidad? this.$moment(seguro.FechaCaducidad).format('DD/MM/YYYY'): '' }}
                                            </td>
                                        </tr>
                                    </table>
                                </v-card-text>

                            </v-card>
                        </v-col>

                        <!-- <v-col cols="12">
                            <v-card outlined :loading="loading">
                                <v-card-text>
                                    <pre style="margin-bottom: 0">{{ _filiacion }}</pre>
                                </v-card-text>
                            </v-card>
                        </v-col> -->
                    </v-row>
                </v-card-text>

                <v-card-actions v-if="hasFiliacion">
                    <v-spacer></v-spacer>
                    <v-btn color="success" @click="clickAccept()" v-if="HideButtonAccept==false">
                        <v-icon left color="success">mdi-check</v-icon>
                        Aceptar
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </div>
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
        readonly: { type: Boolean },
    },

    data() {
        return {
            baner: 'http://app.sis.gob.pe/SisConsultaEnLinea/images/banner.jpg',
            icon: 'mdi-card-account-details',
            title: 'CONSULTA SIS',
            loading: false,
            dialog: false,
            form: new Form({
                TipoBusqueda: 'PorDocumento', // PorFiliacion
                TipoDocumento: 1, //DNI
                NroDocumento: null,

                // Tabla: '10-8',
                Tabla: '8-7',
                Disa: null,
                TipoFormato: 'E',
                NroContrato: null,
                Correlativo: null,


                IncluirBusquedaLocal: false,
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


            seguro: {
                // "idSiasis": "17249406",
                // "Codigo": "7",
                // "AfiliacionDisa": "160",
                // "AfiliacionTipoFormato": "2",
                // "AfiliacionNroFormato": "72918104",
                // "AfiliacionNroIntegrante": null,
                // "DocumentoTipo": "1",
                // "CodigoEstablAdscripcion": "04210",
                // "AfiliacionFecha": "2021-12-13T05:00:00.000000Z",
                // "FullName": "DIAZ RAMOS ROMEL HAMMERLIN",
                // "Paterno": "DIAZ",
                // "Materno": "RAMOS",
                // "Pnombre": "ROMEL",
                // "Onombres": "HAMMERLIN",
                // "Genero": "1",
                // "Fnacimiento": "1995-08-15T05:00:00.000000Z",
                // "IdDistritoDomicilio": "060801",
                // "Estado": true,
                // "Fbaja": null,
                // "DocumentoNumero": "72918104",
                // "MotivoBaja": null,
                // "FbajaOK": null,
                // "canal": null,
                // "DescEESSUbigeo": "Jaen - Jaen - Cajamarca",
                // "CodigoAsegurado": "160-2-72918104",
                // "Establecimiento": "GRAL. JAEN"
            },
        }
    },

    mounted() {
        // this.openForm()
    },

    computed: {
        _filiacion() {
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
        }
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
                this.seguro = {}
                this.sisData.status = false
                this.sisData.filiacion = null
                this.form.clear()
                this.loading = true
                const params = {
                    ...this.form.data(),
                }
                const {data} = await this.form.get('/buscar/filiacion-sis', {params})
                console.log(JSON.stringify(data.filiacion));

                this.sisData.fill(data)
                if(data.status) {
                    this.seguro = data.filiacion
                }else{
                    this.$toast('warning', data.message)
                }

                return data.status? data.filiacion: null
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
