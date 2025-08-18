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
                    <v-col cols="12" sm="8" md="5">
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
                    <v-col cols="12" sm="4" md="4">
                        <v-autocomplete dense outlined clearable :items="_servicios" label="Consultorio"
                            v-model="form.IdServicio" hide-details="auto" :error="form.errors.has('IdServicio')"
                            :error-messages="form.errors.get('IdServicio')" @change="getData()"></v-autocomplete>
                    </v-col>
                    <v-col cols="12" sm="5" md="3">
                        <v-text-field dense outlined
                            type="date"
                            label="Fecha Inicio"
                            hide-details clearable
                            v-model="form.desdeFecha"
                            @keyup.enter="getData()"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="10" sm="5" md="4">
                        <v-text-field dense outlined
                            type="date"
                            label="Fecha Fin"
                            hide-details clearable
                            v-model="form.hastaFecha"
                            @keyup.enter="getData()"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="auto">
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
                        disable-pagination
                        hide-default-footer
                        class="elevation-2 rounded"
                    >
                        <template v-slot:[`item.FechaCreacion`]="{ item }" >
                            {{ item.FechaCreacion | moment('DD-MM-YYYY HH:mm') }}
                        </template>
                        <template v-slot:[`item.EstadoReceta`]="{ item }" >
                            <div>
                                <v-chip x-small dark rounded :color="item.EstadoColor">
                                    {{item.EstadoReceta}}
                                </v-chip>
                            </div>
                            <div>
                                <v-chip x-small rounded outlined>
                                    {{item.PuntoCarga}}
                                </v-chip>
                            </div>
                        </template>
                        <template v-slot:[`item.Sexo`]="{ item }" >
                            <div class="d-flex align-center">
                                <v-chip small outlined :color="item.IdTipoSexo === 1 ? 'primary' : (item.IdTipoSexo === 2 ? 'pink' : 'grey')" class="ma-1" >
                                    <v-icon size="20" left>
                                        {{ item.IdTipoSexo === 1 ? 'mdi-face-man' : (item.IdTipoSexo === 2 ? 'mdi-face-woman' : 'mdi-gender-non-binary') }}
                                    </v-icon> 
                                    {{ item.Edad }}
                                </v-chip>
                            </div>
                        </template>
                    </v-data-table>
                </v-col>
                <v-col cols="12" sm="2" md="2">
                    <v-select dense outlined
                        v-model="itemsPerPage"
                        :items="[10, 25, 50, 100]"
                        label="Ítems por página"
                        hide-details="auto"
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="10" md="10">
                    <v-pagination
                        v-model="page"
                        :length="pageCount"
                        total-visible="5"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>            
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
export default {
    data() {
        return {
            icon: 'mdi-test-tube',
            title: 'EXÁMENES DE LABORATORIO',
            loading: false,
            dialog: false,                     // Controla si el modal está abierto
            selectedDiagnostico: {},           // Almacena el diagnóstico seleccionado

            headers: [
                { value: 'IdExamen', text: 'ID Examen', align: 'center'  },
                { value: 'CPMS', text: 'N° CPMS', align: 'center' },
                { value: 'FechaCreacion', text: 'Fecha Examen', align: 'center' },
                { value: 'Descripcion', text: 'Examen', align: 'left'  },
                { value: 'IdOrden', text: 'N° Orden Lab', align: 'center'  },
                { value: 'EstadoReceta', text: 'Estado Receta', align: 'center'  },
                // { value: 'PuntoCarga', text: 'Punto Carga', align: 'center'  },
                { value: 'Catalogo', text: 'Catálogo', align: 'center'  },
                { value: 'IdCuenta', text: 'N° Cuenta', align: 'center'  },
                { value: 'Historia', text: 'N° Historia Clínica', align: 'center' },
                { value: 'Paciente', text: 'Paciente' },
                { value: 'Sexo', text: 'Sexo', align: 'center' },
                // { value: 'Edad', text: 'Edad', align: 'center' },

                { value: 'Medico', text: 'Médico Tratante' },
                { value: 'Consultorio', text: 'Consultorio', align: 'left' },
                { value: 'TipoServicio', text: 'Tipo Servicio', align: 'center'  },
                // { value: 'Tecnico', text: 'Técnico' },
                // { value: 'Filiacion', text: 'SIS' },
            ],

            form: new Form({
                desdeFecha: this.getFirstDayOfMonth(),
                hastaFecha: this.getCurrentDate(),
                // hastaFecha: this.$moment('05-12-2022 1:29 PM', 'DD-MM-YYYY hh:mm A').format('YYYY-MM-DDTHH:mm'),
                BuscarPor: 'NroCuenta',
                BuscarTexto: null,
                IdServicio: null,
            }),
            filtros: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia Clínica', value: 'NroDocumento' },
                { text: 'Apellidos', value: 'ApellidosNombres' },
            ],

            items: [],
            
            itemsLoaded: false,
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,
        }
    },
    mounted() {
        this.getData()
    },
    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
            tiposServicios: state => state.repo.maestras.tiposServicios,
        }),
        _servicios() {
                return this.servicios.filter(x => x.IdTipoServicio === 2 || x.IdTipoServicio === 3 || x.IdTipoServicio === 1);
            },
    },

    methods: {
        onGenerate() {
            let url = '/laboratorio/reports/examenes?format=excel'
            url += `&desdeFecha=${this.form.desdeFecha}`
            url += `&hastaFecha=${this.form.hastaFecha}`
            window.open(url, '_blank')
        },
        getFirstDayOfMonth() {
            const date = new Date();
            return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-01`;
        },
        getCurrentDate() {
            const date = new Date();
            return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const {data} = await this.form.get('/laboratorio/reports/examenes', { params })
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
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