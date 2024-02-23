<template>
    <v-card>
        <v-card-title>
            {{ title }}

            <v-btn icon color="primary" @click="getData()" :loading="loading" class="ml-3">
                <v-icon>mdi-magnify</v-icon>
            </v-btn>

            <v-spacer></v-spacer>

            <v-btn
                small text
                @click="$router.go(-1)"
            >
                Volver
            </v-btn>

            <v-btn color="green"
                small text
                @click="onGenerate()"
            >
                <v-icon left>mdi-file-excel</v-icon>
                Generar
            </v-btn>
        </v-card-title>
        <v-card-text>

            <v-row>
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="datetime-local"
                        label="Buscar"
                        single-line
                        hide-details
                        v-model="form.desdeFecha"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="datetime-local"
                        label="Buscar"
                        single-line
                        hide-details
                        v-model="form.hastaFecha"
                         @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
            </v-row>

            <v-data-table dense
                :headers="headers"
                :items="items"
                pagination.sync="pagination"
                :loading="loading"
            >

                <template v-slot:[`item.index`]="{ index }" >
                    {{ index + 1 }}
                </template>

                <template v-slot:[`item.FechaCreacion`]="{ item }" >
                    {{ item.FechaCreacion | moment('YYYY/MM/DD HH:mm') }}
                </template>

                <template v-slot:[`item.TipoAtencion`]="{ item }" >
                    {{ item.TipoAtencion | capitalize }}
                </template>

                <template v-slot:[`item.Servicio`]="{ item }" >
                    {{ item.Servicio | capitalize }}
                </template>

                <template v-slot:[`item.Paciente`]="{ item }" >
                    {{ item.Paciente | capitalize }}
                </template>

                <template v-slot:[`item.Medico`]="{ item }" >
                    {{ item.Medico | capitalize }}
                </template>

                <template v-slot:[`item.Tecnico`]="{ item }" >
                    {{ item.Tecnico | capitalize }}
                </template>
             
                <template v-slot:[`item.Diagnosticos`]="{ item }" >
                    <ul style="margin-bottom: 0px;">
                        <li
                            v-for="(diagnostico, key) in item.Diagnosticos"
                            :key="key"
                            v-html="`${diagnostico.CodigoDiagnostico} - ${diagnostico.Diagnostico}`"
                        ></li>
                    </ul>
                </template>

            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            title: 'INGRESOS DE EMERGENCIA',
            loading: false,

            headers: [
                { value: 'index', text: 'N°' },
                { value: 'FechaCreacion', text: 'Fecha' },
                { value: 'TipoAtencion', text: 'Tipo Atención' },
                { value: 'Servicio', text: 'Servicio' },
                { value: 'Historia', text: 'N° Historia Clínica' },
                { value: 'Paciente', text: 'Paciente' },
                { value: 'Diagnosticos', text: 'Diagnósticos' },
                { value: 'Medico', text: 'Médico' },
                { value: 'Tecnico', text: 'Técnico' },
                { value: 'Filiacion', text: 'SIS' },
            ],

            form: new Form({
                desdeFecha: this.$moment().startOf('day').add(8, 'hours').format('YYYY-MM-DDTHH:mm'),
                hastaFecha: this.$moment().startOf('day').add(20, 'hours').format('YYYY-MM-DDTHH:mm'),
                // hastaFecha: this.$moment('05-12-2022 1:29 PM', 'DD-MM-YYYY hh:mm A').format('YYYY-MM-DDTHH:mm'),
            }),

            items: [],
        }
    },

    methods: {

        onGenerate() {
            let url = '/emergencia/reporte/ingresos?format=pdf'
            url += `&desdeFecha=${this.form.desdeFecha}`
            url += `&hastaFecha=${this.form.hastaFecha}`
            window.open(url, '_blank')
        },

        async getData() {
            try {
                this.loading = true
                const {data} = await this.form.get('/emergencia/reporte/ingresos', {
                    params: {...this.form.data() }
                })
                this.items = data.data
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style>

</style>