<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex">
            FINANCIAMIENTO {{form.idSiasis}}
            <v-spacer></v-spacer>

            <ConsultaFiliacionSis ref="ConsultaFiliacion" @click:accept="handleConsultaFiliacion" show-open-btn/>

        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <!-- IdFuenteFinanciamiento -->
                <v-col cols="12">
                    <v-select dense
                        :items="meta.fuentesFinanciamiento"
                        :label="`Fte. Financiam/IAFA ${form.IdFuenteFinanciamiento||''}`"
                        v-model="form.IdFuenteFinanciamiento"
                        hide-details="auto"
                        :error="form.errors.has('IdFuenteFinanciamiento')"
                        :error-messages="form.errors.get('IdFuenteFinanciamiento')"
                        @change="changeFuenteFinanciamiento()"
                        :readonly="_readonly"
                    ></v-select>
                </v-col>
                <!-- IdFormaPago -->
                <v-col cols="12">
                    <v-select dense
                        :items="_tiposFinanciamiento"
                        :label="`Producto/Plan ${form.IdFormaPago||''}`"
                        v-model="form.IdFormaPago"
                        hide-details="auto"
                        :error="form.errors.has('IdFormaPago')"
                        :error-messages="form.errors.get('IdFormaPago')"
                        :loading="loadingTiposFinanciamiento"
                        @change="changeTipoFinanciamiento()"
                        :readonly="_readonly"
                    ></v-select>
                </v-col>
                <!-- CodigoPrestacion -->
                <!-- <v-col cols="12">
                    <v-autocomplete dense
                        :items="_sisServicios"
                        :label="`Cod.Prestacion (SIS) ${form.CodigoPrestacion || ''}`"
                        v-model="form.CodigoPrestacion"
                        hide-details="auto"
                        :error="form.errors.has('CodigoPrestacion')"
                        :error-messages="form.errors.get('CodigoPrestacion')"
                        :disabled="form.IdFuenteFinanciamiento!=3"
                        :loading="loadingServiciosSIS"
                        :readonly="_readonly"
                    ></v-autocomplete>
                </v-col> -->

                <!-- IdSiaSis -->
                <v-col cols="6">
                    <v-text-field dense
                        label="IdSiaSis"
                        v-model="form.IdSiaSis"
                        hide-details="auto"
                        :error="form.errors.has('IdSiaSis')"
                        :error-messages="form.errors.get('IdSiaSis')"
                        disabled
                    ></v-text-field>
                </v-col>

                <!-- CodigoPrestacion -->
                <v-col cols="6">
                    <v-text-field dense
                        label="Cod.Prestación"
                        v-model="form.CodigoPrestacion"
                        hide-details="auto"
                        :error="form.errors.has('CodigoPrestacion')"
                        :error-messages="form.errors.get('CodigoPrestacion')"
                        :loading="loadingServiciosSIS"
                        disabled
                    ></v-text-field>
                </v-col>

            </v-row>
        </v-card-text>

    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object },
        meta: { type: Object },
        paciente: { type: Object },
        servicioSeleccionado: { type: Object },
    },

    data() {
        return {
            tiposFinanciamiento: [],
            sisServicios: [],

            loadingAfiliacion: false,
            loadingTiposFinanciamiento: false,
            loadingServiciosSIS: false,
        }
    },

    computed: {
        _tiposFinanciamiento () {
            const fuente = this.meta.fuentesFinanciamiento.find(x => x.value == this.form.IdFuenteFinanciamiento)
            return fuente? fuente.tarifas: []
        },

        // _sisServicios() {
        //     return this.meta.sisServicios.map( item => {
        //         return {
        //             value: item.dServicioCodigo,
        //             text: item.dServicioCodigo+'- '+item.dServicio
        //         }
        //     })
        // },

        _readonly() {
            return !!this.form.IdAtencion
        }
    },

    methods: {
        handleConsultaFiliacion({filiacion}) {
            // console.log('handleConsultaFiliacion', filiacion)
            this.$refs.ConsultaFiliacion.closeForm()
            if(filiacion==null) return
            this.form.IdSiaSis = filiacion.idSiasis
            this.form.IdFuenteFinanciamiento = 3 //SIS
            this.form.IdFormaPago = 2 //SIS
            this.form.CodigoPrestacion =  this.servicioSeleccionado.FuaCodigoPrestacion
        },

        async consultaFiliacionSis(){
            try {
                this.form.Filiacion = {}
                this.loadingFiliacion = true
                this.$refs.ConsultaFiliacion.form.TipoBusqueda = 'PorIdPaciente'
                this.$refs.ConsultaFiliacion.form.IdPaciente = this.form.IdPaciente
                await this.$refs.ConsultaFiliacion.getData();
                this.$refs.ConsultaFiliacion.clickAccept();
            } catch (error) {
                this.$toast('error', 'Error al consultar la filiacion.')
            } finally {
                this.loadingFiliacion = false
            }
        },

        changeFuenteFinanciamiento() {
            this.form.IdFormaPago = null
            this.form.CodigoPrestacion = null
            this.form.IdSiaSis = null
            if(this.form.IdFuenteFinanciamiento==3) {
                this.form.CodigoPrestacion =  this.servicioSeleccionado.FuaCodigoPrestacion
            }
        },

        changeTipoFinanciamiento() {
            // this.form.CodigoPrestacion = null
        },

        calEdadYYYYMMDD(fechaNac, horaNac){
            const fechaHoraNac = horaNac? fechaNac+' '+horaNac: fechaNac
            let age = this.calEdad(fechaHoraNac)
            let YYYYMMDD = age? [ ('0000'+age.years).slice(-4), ('00'+age.months).slice(-2), ('00'+age.days).slice(-2)].join(""): "00000000"
            return YYYYMMDD
        },

        calEdad(date, inputFormat=null) {
            if(!date) return null

            // date = this.$moment(date, inputFormat)
            date = this.$moment(date)
            let now = this.$moment()

            let years = now.diff(date, 'year');
            date.add(years, 'years');

            let months = now.diff(date, 'months');
            date.add(months, 'months');

            let days = now.diff(date, 'days');
            date.add(days, 'days');

            let hours = now.diff(date, 'hours');
            date.add(hours, 'hours');

            let minutes = now.diff(date, 'minutes');
            date.add(minutes, 'minutes');

            let seconds = now.diff(date, 'seconds');

            return {years, months, days, hours, minutes, seconds}
        },
    },
}
</script>

<style>

</style>
