<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex">
            FINANCIAMIENTO {{form.idSiasis}}
            <v-spacer></v-spacer>
            <v-btn color="info" x-small class="ml-3" rounded outlined
                @click="getAfiliacion(this.form.IdPaciente)"
                :loading="loadingAfiliacion"
                v-if="this.form.IdPaciente"
            >
                SIS
                <v-icon small>mdi-magnify</v-icon>SIS
            </v-btn>
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <!-- IdFuenteFinanciamiento -->
                <v-col cols="12">
                    <v-select dense
                        :items="meta.financiamientos"
                        :label="`Fte. Financiam/IAFA ${form.IdFuenteFinanciamiento||''}`"
                        v-model="form.IdFuenteFinanciamiento"
                        hide-details="auto"
                        :error="form.errors.has('IdFuenteFinanciamiento')"
                        :error-messages="form.errors.get('IdFuenteFinanciamiento')"
                        @change="changeFuenteFinanciamiento()"
                    ></v-select>
                </v-col>
                <!-- IdFormaPago -->
                <v-col cols="12">
                    <v-select dense
                        :items="tiposFinanciamiento"
                        :label="`Producto/Plan ${form.IdFormaPago||''}`"
                        v-model="form.IdFormaPago"
                        hide-details="auto"
                        :error="form.errors.has('IdFormaPago')"
                        :error-messages="form.errors.get('IdFormaPago')"
                        :loading="loadingTiposFinanciamiento"
                    ></v-select>
                </v-col>

                <!-- CodigoPrestacion -->
                <v-col cols="12">
                    <v-autocomplete dense
                        :items="sisServicios"
                        item-value="dServicioCodigo"
                        item-text="text"
                        label="Cod.Prestacion (SIS)"
                        v-model="form.CodigoPrestacion"
                        hide-details="auto"
                        :error="form.errors.has('CodigoPrestacion')"
                        :error-messages="form.errors.get('CodigoPrestacion')"
                        :disabled="form.IdFuenteFinanciamiento!=3"
                    ></v-autocomplete>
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
    },

    data() {
        return {
            tiposFinanciamiento: [],
            sisServicios: [],

            loadingAfiliacion: false,
            loadingTiposFinanciamiento: false
        }
    },

    methods: {

        async getAfiliacion(IdPaciente) {
            try {
                this.loadingAfiliacion = true
                const params = {
                    IdPaciente
                }
                const {data} = await axios.get('/buscar/paciente-sis', {params})
                const filiacion = data.filiacion

                if(filiacion) {
                    this.form.idSiasis = filiacion.idSiasis
                    this.form.IdFuenteFinanciamiento = 3
                    this.form.IdFormaPago = 2
                    this.getTiposFinanciamientos()
                    this.getSisServicios()
                }else {
                    // this.form.idSiasis = null
                    // this.form.IdFuenteFinanciamiento = null
                    // this.form.IdFormaPago = null
                    this.$toast('warning', 'El paciente no tiene filiacion SIS')
                }
            } catch (error) {
                // this.form.idSiasis = null
                // this.form.IdFuenteFinanciamiento = null
                // this.form.IdFormaPago = null
                // // console.log(error.message)
                this.$toast('error', 'No se pudo recuperar los servicios SIS')
            } finally {
                this.loadingAfiliacion = false
            }
        },

        changeFuenteFinanciamiento() {
            this.form.IdFormaPago = null
            this.form.CodigoPrestacion = null
            this.getTiposFinanciamientos()

            if(this.form.IdFuenteFinanciamiento==3) {
                this.getSisServicios()
            }
        },

        async getSisServicios() {
            this.sisServicios = [];
            try {
                const params = {
                    service: 'getSisServicios',
                    edadYYYYMMDD: this.calEdadYYYYMMDD(this.paciente.FechaNacimiento, this.paciente.HoraNacimiento),
                    IdTipoSexo: this.paciente.IdTipoSexo,
                    IdFuenteFinanciamiento: this.form.IdFuenteFinanciamiento
                }
                const {data} = await axios.get('/common', {params})
                this.sisServicios = data.servicios.map( item => {
                    return {
                        ...item,
                        text: item.dServicioCodigo+'- '+item.dServicio
                    }
                })
            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'No se pudo recuperar los servicios SIS')
            }
        },

        async getTiposFinanciamientos(){
            this.tiposFinanciamiento = []
            try {
                this.loadingTiposFinanciamiento = true
                const params = {
                    service: 'getTiposFinanciamientosTarifaSeleccionarPorPlan',
                    IdFuenteFinanciamiento: this.form.IdFuenteFinanciamiento
                }
                const {data} = await axios.get('/emergencia/common', {params})


                this.tiposFinanciamiento = data.financiamiento_tipos.map( x => {
                    console.log(x)
                    return {
                        ...x,
                        value: parseInt(x.IdTipoFinanciamiento),
                        text: x.Descripcion,
                    }
                })
            } catch (error) {
                console.error(error.message)
            } finally {
                this.loadingTiposFinanciamiento = false
            }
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