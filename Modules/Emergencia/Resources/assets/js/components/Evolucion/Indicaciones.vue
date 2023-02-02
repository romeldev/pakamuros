<template>
    <v-row>
        <v-col cols="12">
            <v-select dense rows="4" outlined
                :items="dietas"
                label="DIETA"
                v-model="form.IdDieta"
                hide-details="auto"
                :error="form.errors.has('IdDieta')"
                :error-messages="form.errors.get('IdDieta')"
            ></v-select>
        </v-col>

        <v-col cols="12">
            <!-- <v-btn info small @click="onGenerate">
                <v-icon left>mdi-auto-fix</v-icon>
                Generar
            </v-btn> -->
            <v-data-table dense
                :headers="headers"
                :items="_medicamentos"
                mobile-breakpoint="0"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
            >

                <template v-slot:[`item.Cantidad`]="{ item }" >
                    {{ ('00'+item.Cantidad).slice(-2) }}
                </template>
            </v-data-table>

            <!-- <v-textarea dense rows="4" outlined
                label="Evolucion"
                v-model="form.Evolucion"
                hide-details="auto"
                :error="form.errors.has('Evolucion')"
                :error-messages="form.errors.get('Evolucion')"
            ></v-textarea> -->
        </v-col>
    </v-row>
</template>

<script>
export default {

    props: {
        IdVisitaMedica: { type: Number },
        recetas: { type: Array, default: () => [] },
        dietas: { type: Array, default: () => [] },
    },

    data() {
        return {
            form: new Form({
                RecetaIndicaciones: null,
                IdDieta: null,
            }),

            headers: [
                { value: 'Cantidad', text: 'CANT', width: '80', align: 'center' },
                { value: 'Nombre', text: ' NOMBRE' },
                { value: 'Dosis', text: 'DOSIS', width: '80', align: 'center' },
                { value: 'Observaciones', text: 'FRECUENCIA', width: '200', align: 'left' },
                { value: 'Via', text: 'VIA', width: '130', align: 'center'  },
            ]
        }
    },

    computed: {
        recetasFarm() {
            return this.recetas.filter(x => x.IdPuntoCarga == 5)
        },
        
        _medicamentos() {
            let medicamentos = []
            this.recetasFarm.forEach( receta => {
                medicamentos.push(...receta.detalles)
            })

            return medicamentos
        }
    },

    methods: {
        async onGenerate() {
            try {
                const {data} = await axios.post(`/visitas-medicas/${this.IdVisitaMedica}/inidicaciones/generar`)
                console.log(data)
            } catch (error) {
                this.$toast('error', 'Error al generar las indicaciones medicas')
            }
        }
    }
}
</script>

<style>

</style>
