<template>

    <div>
        <v-btn color="info" x-small rounded outlined
            @click="openForm()"
            :loading="loading"
            v-if="ShowOpenBtn"
        >
            <v-icon small>mdi-web</v-icon>SIS
        </v-btn>
        <v-dialog
            v-model="dialog"
            persistent
            scrollable
            width="900"
            :fullscreen="$vuetify.breakpoint.smAndDown"
        >
            <v-card>
                <v-card-title>
                    <v-icon v-if="icon" left>{{ icon }}</v-icon>
                    {{ title }}
                    <v-spacer></v-spacer>
                    <v-btn @click="closeForm()" icon>
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-card-text class="pa-0">
                    

                    <iframe
                        :src="url"
                        width="100%"
                        title="description"
                        height="500px"
                    ></iframe>
                    
                </v-card-text>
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
    },

    data() {
        return {
            // url: 'http://app.sis.gob.pe/SisConsultaEnLinea/Consulta/frmConsultaEnLinea.aspx',
            url: 'https://contingenciasis.minsa.gob.pe/frmConsultaContingencia.aspx',
            icon: 'mdi-card-account-details',
            title: 'CONSULTA AFILIADO SIS',
            loading: false,
            dialog: false,
            form: new Form({
                TipoBusqueda: 'PorDocumento', // PorFiliacion
                TipoDocumento: 1, //DNI
                NroDocumento: null,

                // Tabla: '10-8',
                Tabla: '8-7',
                TipoFormato: 2,
                Disa: null,
                NroContrato: null,
                Correlativo: null,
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
            })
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

        openForm() {
            this.form.clear()
            this.form.reset()
            this.sisData.reset()
            this.dialog = true
            !this.loadedMeta && this.getMeta()
        },

        closeForm() {
            this.dialog = false
            this.form.clear()
            this.form.reset()
            this.sisData.reset()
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
                const {data} = await this.form.get('/buscar/filiacion-sis', {params})
                this.sisData.fill(data)
                if( !this.sisData.status ){
                    this.$toast('warning', 'No se encontraron resultados de la filiación')
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style>

</style>
