<template>
    <v-dialog
        v-model="dialog"
        scrollable width="500"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- IdCapitulo -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="date"
                            label="Fecha actual"
                            v-model="form.FechaActual"
                            hide-details="auto"
                            :error="form.errors.has('FechaActual')"
                            :error-messages="form.errors.get('FechaActual')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="date"
                            label="F.U.R."
                            v-model="form.Fur"
                            hide-details="auto"
                            :error="form.errors.has('Fur')"
                            :error-messages="form.errors.get('Fur')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <pre>{{  form.data() }}</pre>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn @click="calcular()">Calcular</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-calculator',
            title: 'CALCULADORA - GESTANTE',
            apiResource: '/general/diagnosticos',
            dialog: false,
            saving: false,

            form: new Form({
                FechaActual: this.$moment().format('YYYY-MM-DD'),
                Fur: '2023-08-15',

                Rpp: null,
                EGSem: null,
                EGDia: null,

                Rpp2: null,

            }),
        }
    },

    computed: {
        _Fpp() {
            // calcular la fecha probable de parto basado en la fecha de ultima regla

        }
    },

    methods: {
        open() {
            this.form.clear()
            this.form.reset()
            this.dialog = true
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        calcular() {
            this.form.Fpp = this.calcularFPP(this.form.Fur)
            this.form.EGSem = this.calcularEG(this.form.Fur, this.form.FechaActual).semanas
            this.form.EGDia = this.calcularEG(this.form.Fur, this.form.FechaActual).dias

            this.form.Fpp2 = this.calcularFPP2(13, 1)
        },

        calcularFPP(fur) {
            if (this.$moment(fur).isValid()) {
                const duracionGestacion = 280; // Duración típica de un embarazo en días
                return this.$moment(fur).add(duracionGestacion, 'days').format('YYYY-MM-DD');
            } else {
                // Manejar errores si las fechas no son válidas
                this.$toast('error', 'Las fecha para calcular fpp no es valida')
                return null;
            }
        },

        //calcular la FPP basa en la edad Gestancional
        calcularFPP2(semanas, dias, fechaActual=null) {
            if(!fechaActual) fechaActual = this.$moment().format('YYYY-MM-DD');
            const diffDays = (semanas * 7) + dias;
            const fur = this.$moment(fechaActual).subtract(diffDays, 'days').format('YYYY-MM-DD');
            return this.calcularFPP(fur);
        },

        calcularEG(fur, fechaActual=null) {
            if(!fechaActual) fechaActual = this.$moment().format('YYYY-MM-DD');
            const diffDays = this.$moment(fechaActual).diff(this.$moment(fur), 'days');
            return {
                semanas: Math.floor(diffDays / 7),
                dias: diffDays % 7,
            }

        }
    }
}
</script>

<style>

</style>
