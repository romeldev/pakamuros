<template>
    <v-card class="elevation-0">
        <v-card-subtitle>
            <fieldset>
                <legend>
                    <v-row dense>
                        <v-col cols="auto">
                            <v-chip small label outlined>
                                <v-icon left small>{{ icon }}</v-icon>
                                    {{ title }}
                            </v-chip>
                        </v-col>
                        <v-spacer></v-spacer>
                            <v-col cols="auto" class="d-flex flex-column flex-sm-row">
                                <v-spacer></v-spacer>
                                <v-btn :block="$vuetify.breakpoint.smAndDown" dark color="#107D42" small @click="onGenerate()">
                                    <v-icon left> mdi-microsoft-excel </v-icon>Exportar
                                </v-btn>
                            </v-col>
                    </v-row>
                </legend>
                <v-row dense>
                    <v-col cols="12" sm="8" md="5" lg="4">
                        <v-text-field dense outlined
                            type="search" clearable
                            label="Buscar"
                            v-model="form.BuscarTexto"
                            hide-details="auto"
                            :error="form.errors.has('BuscarTexto')"
                            :error-messages="form.errors.get('BuscarTexto')"
                            @keyup.enter="getData()"
                            class="input-prepend"
                        >
                            <template #prepend>
                                <div style="width: 150px;">
                                    <v-select dense outlined
                                        :items="filtros"
                                        label="Filtro"
                                        v-model="form.BuscarPor"
                                        hide-details="auto"
                                        :error="form.errors.has('BuscarPor')"
                                        :error-messages="form.errors.get('BuscarPor')"
                                        @search="getData()"
                                    ></v-select>
                                </div>
                            </template>
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" sm="5" md="4" lg="3">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Buscar"
                            hide-details clearable
                            v-model="form.desdeFecha"
                            @keyup.enter="getData()"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="5" md="4" lg="3">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Buscar"
                            hide-details clearable
                            v-model="form.hastaFecha"
                            @keyup.enter="getData()"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="2" sm="2" md="1">
                        <v-btn fab small color="primary" @click="getData()" :loading="loading">
                            <v-icon>mdi-magnify</v-icon>
                        </v-btn>
                    </v-col>
                </v-row>
            </fieldset>
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        pagination.sync="pagination"
                        :loading="loading"
                        disable-sort
                        class="elevation-2 rounded"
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

                            <!-- Tu tabla/slot actual -->
                            <template v-slot:[`item.Diagnosticos`]="{ item }">
                                <div v-for="(diagnostico, key) in item.Diagnosticos" :key="key">
                                    <v-chip x-small dark color="success"
                                        @click="openDialog(diagnostico)" style="cursor: pointer;"     
                                    >
                                        {{ diagnostico.CodigoDiagnostico }}
                                    </v-chip>
                                </div>
                            </template>
                    </v-data-table>
                </v-col>
            </v-row>            
        </v-card-text>
        <v-dialog v-model="dialog" max-width="550">
            <v-card>
                <v-card-title>
                    <v-icon left>mdi-loupe</v-icon>
                    <b>DIAGNÓSTICO&nbsp;&nbsp;</b>
                    <v-chip x-small outlined dark color="success">{{ selectedDiagnostico.CodigoDiagnostico }}</v-chip> 
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="dialog = false">
                        <v-icon>mdi-close</v-icon>
                    </v-btn> 
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-3">
                    <v-row>
                        <v-col cols="12" sm="6">
                            <v-text-field outlined readonly dense hide-details="auto" label="Tipo Dx"
                                v-model="selectedDiagnostico.SubclasificacionDx">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field outlined readonly dense hide-details="auto" label="Orden Dx"
                                v-model="selectedDiagnostico.OrdenDx">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea outlined readonly auto-grow rows="2" dense hide-details="auto" label="Diagnótico"
                                v-model="selectedDiagnostico.Diagnostico">
                            </v-textarea>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
       </v-dialog>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-stethoscope',
            title: 'INGRESOS DE TRIAJES EMERGENCIA',
            loading: false,
            dialog: false,                     // Controla si el modal está abierto
            selectedDiagnostico: {},           // Almacena el diagnóstico seleccionado

            headers: [
                { value: 'IdCuenta', text: 'N° Cuenta', align: 'center'  },
                { value: 'Historia', text: 'N° Historia Clínica', align: 'center' },
                { value: 'Paciente', text: 'Paciente' },
                { value: 'FechaCreacion', text: 'Fecha Ingreso', align: 'center' },
                { value: 'TriajeIngreso', text: 'Triaje Ingreso', align: 'center' },
                { value: 'TipoAtencion', text: 'Tipo Atención', align: 'center' },
                { value: 'Servicio', text: 'Servicio Ingreso', align: 'center'  },
                { value: 'Diagnosticos', text: 'Diagnósticos', align: 'center' },
                { value: 'Medico', text: 'Médico Ingreso' },
                // { value: 'Tecnico', text: 'Técnico' },
                // { value: 'Filiacion', text: 'SIS' },
            ],

            form: new Form({
                desdeFecha: this.$moment().startOf('month').add(8, 'hours').format('YYYY-MM-DDTHH:mm'),
                hastaFecha: this.$moment().startOf('day').add(20, 'hours').format('YYYY-MM-DDTHH:mm'),
                // hastaFecha: this.$moment('05-12-2022 1:29 PM', 'DD-MM-YYYY hh:mm A').format('YYYY-MM-DDTHH:mm'),
                BuscarPor: 'NroCuenta',
                BuscarTexto: null,
            }),
            filtros: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia Clínica', value: 'NroDocumento' },
                { text: 'Apellidos', value: 'ApellidosNombres' },
            ],

            items: [],
        }
    },
    mounted() {
        this.getData()
    },
    methods: {
        openDialog(diagnostico) {
            this.selectedDiagnostico = diagnostico;  // Asigna el diagnóstico al modal
            this.dialog = true;                      // Abre el modal
        },
        onGenerate() {
            let url = '/emergencia/reporte/ingresos?format=pdf'
            url += `&desdeFecha=${this.form.desdeFecha}`
            url += `&hastaFecha=${this.form.hastaFecha}`
            window.open(url, '_blank')
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data()
                }
                const {data} = await this.form.get('/emergencia/reporte/ingresos', { params })
                this.items = data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
    @media (min-width: 1264px) {  /* breakpoint lg de Vuetify */
        .custom-width {
            flex: 0 0 12.5%;  /* 1.5/12 = 12.5% */
            max-width: 12.5%;
        }
        .custom-fecha {
            flex: 0 0 20.80% !important;  /* 2.5/12 = 20.8333% */
            max-width: 20.80% !important;
        }
    }
</style>