<template>
    <v-card outlined class="ma-3">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}

            <!-- <v-btn icon class="ml-3" color="primary" @click="clearFiltro()">
                <v-icon >mdi-magnify</v-icon>
            </v-btn> -->
            <v-spacer></v-spacer>
        </v-card-title>

        <v-card-text class="pa-0">
            <v-row class="pa-3 mb-3">
                <!-- DesdeFecha -->
                <v-col cols="12" sm="3">
                    <v-text-field dense clearable outlined
                        type="date"
                        label="Desde"
                        v-model="form.DesdeFecha"
                        hide-details="auto"
                        :error="form.errors.has('DesdeFecha')"
                        :error-messages="form.errors.get('DesdeFecha')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <!-- HastaFecha -->
                <v-col cols="12" sm="3">
                    <v-text-field dense clearable outlined
                        type="date"
                        label="Hasta"
                        v-model="form.HastaFecha"
                        hide-details="auto"
                        :error="form.errors.has('HastaFecha')"
                        :error-messages="form.errors.get('HastaFecha')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <!-- IdMedico -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense outlined clearable
                        :items="medicos"
                        label="Médico"
                        v-model="form.IdMedico"
                        hide-details="auto"
                        :error="form.errors.has('IdMedico')"
                        :error-messages="form.errors.get('IdMedico')"
                        @change="getData()"
                    ></v-autocomplete>
                </v-col>

                <!-- BuscarTexto / BuscarPor -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="search"
                        placeholder="Buscar Filtro"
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
                                    placeholder="Filtro"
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

                <v-col cols="12" sm="3">
                    <v-checkbox dense clearable outlined
                        true-value="1"
                        false-value="0"
                        label="Solo con ordenes"
                        v-model="form.SoloConOrdenes"
                        hide-details="auto"
                        :error="form.errors.has('SoloConOrdenes')"
                        :error-messages="form.errors.get('SoloConOrdenes')"
                        @change="getData()"
                    ></v-checkbox>
                </v-col>
                <v-col cols="12" sm="3">
                    <v-autocomplete dense outlined clearable
                        :items="ordenOpt"
                        label="Ordenar por"
                        v-model="form.OrdenarPor"
                        hide-details="auto"
                        :error="form.errors.has('OrdenarPor')"
                        :error-messages="form.errors.get('OrdenarPor')"
                        @change="getData()"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="12" sm="3">
                    <v-btn @click="getData()" :loading="loading" class="info">
                        <v-icon left>mdi-magnify</v-icon>
                        Buscar
                    </v-btn>
                </v-col>
            </v-row>

            <v-data-table dense
                :headers="headers"
                :items="items"
                :loading="loading"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                mobile-breakpoint="0"
            >
                <template v-slot:[`item.Interconsultas`]="{ item }" >
                    <v-chip v-for="(interconsulta, key) in item.Interconsultas"
                        :key="key"
                        label
                        color="info"
                        outlined
                        small
                        class="mt-1"
                    >
                        {{ interconsulta }}
                    </v-chip>
                </template>
                <template  v-slot:[`item.actions`]="{ item }" >
                    <v-btn icon small color="primary" @click="openCuenta(item)">
                        <v-icon> mdi-arrow-right-drop-circle </v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>

        <v-card-actions>
            <div style="width: 120px;">
                <v-select dense outlined
                    v-model="itemsPerPage"
                    :items="[10, 25, 50, 100]"
                    label="Item por pagina"
                    hide-details="auto"
                    @change="getData()"
                ></v-select>
            </div>
            <v-pagination class="mx-auto"
                v-model="page"
                :length="pageCount"
                total-visible="7"
                @input="getData(false)"
            ></v-pagination>
        </v-card-actions>
    </v-card>
</template>

<script>
import { mapState } from 'vuex';

export default {

    data() {
        return {
            loading: false,
            icon: "mdi-file-document",
            title: "ORDENES MÉDICAS - CE",
            apiResource: "/ce/atencion/ordenes-medicas/records",

            form: new Form({
                IdMedico: null,
                BuscarPor: 'NroHistoria',
                BuscarTexto: null,
                DesdeFecha: null,//this.$moment().startOf("month").format("YYYY-MM-DD"),
                HastaFecha: null, //this.$moment().format("YYYY-MM-DD"),
                SoloConOrdenes: '1',
                OrdenarPor: 'IdCuentaAtencion',
            }),

            headers: [
                { text: "N° Cuenta", value: "IdCuentaAtencion" },
                { text: "N° Archivo", value: "NumeroArchivo" },
                { text: "N° Historia", value: "NumeroHistoria" },
                { text: "Paciente", value: "Paciente" },
                { text: "ServicioIngreso", value: "ServicioIngreso" },
                { text: "MedicoIngreso", value: "MedicoIngreso" },
                { text: "FechaConsulta", value: "FechaIngreso" },
                { text: "Interconsultas", value: "Interconsultas" },
                { text: "Solicitudes", value: "Recetas" },
                { text: "Destino", value: "DestinoAtencion" },
                { text: "Observacion", value: "Observaciones" },
                { text: "", align: "end", value: "actions", with: "50px" },
            ],

            filtros: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia', value: 'NroHistoria' },
                { text: 'N° Archivo', value: 'NroArchivo' },
                { text: 'Apellidos', value: 'ApellidosNombres' },
            ],

            items: [],
            ordenOpt: [
                { text: 'N° Cuenta', value: 'IdCuentaAtencion' },
                { text: 'FechaConsulta', value: 'FechaIngreso' },
            ],
            itemsPerPage: 25,
            pageCount: 0,
            page: 1,
        }
    },

    mounted() {
        this.loadFiltro()
        //this.getData()
    },

    computed: {
        ...mapState({
            medicos: state => state.repo.maestras.medicos,
        }),
    },

    methods: {
        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            this.saveFiltro()
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const {data} = await this.form.get(this.apiResource, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page

                //console.log(this.items)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al cargar los datos')
            } finally {
                this.loading = false
            }
        },

        openCuenta(cuenta){
            this.$router.push({ name: "archivo.informatizado.registro", params: { id: cuenta.IdCuentaAtencion } });
        },

        loadFiltro(){
            this.itemsPerPage = this.$route.query.ItemsPerPage? parseInt(this.$route.query.ItemsPerPage): 25
            this.page = this.$route.query.Page? parseInt(this.$route.query.Page): 1
            this.form.BuscarPor = this.$route.query.BuscarPor || 'NroHistoria'
            this.form.BuscarTexto = this.$route.query.BuscarTexto || null

            this.form.OrdenarPor = this.$route.query.OrdenarPor?? 'IdCuentaAtencion'
            this.form.SoloConOrdenes = this.$route.query.SoloConOrdenes?? '1'

            if(this.$route.query.DesdeFecha===undefined){
                this.form.DesdeFecha = null
            }else{
                this.form.DesdeFecha = this.$route.query.DesdeFecha || null
            }

            if(this.$route.query.HastaFecha===undefined){
                this.form.HastaFecha = this.$moment().format('YYYY-MM-DD')
            }else{
                this.form.HastaFecha = this.$route.query.HastaFecha || null
            }

            this.getData(false)
        },

        saveFiltro(){
            const beforeQuery = {...this.$route.query}
            const newQuery = {}

            newQuery.DesdeFecha = this.form.DesdeFecha
            newQuery.HastaFecha = this.form.HastaFecha

            if(this.form.OrdenarPor) newQuery.OrdenarPor = this.form.OrdenarPor
            if(this.form.SoloConOrdenes) newQuery.SoloConOrdenes = this.form.SoloConOrdenes+''
            if(this.form.BuscarPor) newQuery.BuscarPor = this.form.BuscarPor
            if(this.form.BuscarTexto) newQuery.BuscarTexto = this.form.BuscarTexto
            if(this.page) newQuery.Page = this.page+''
            if(this.itemsPerPage) newQuery.ItemsPerPage = this.itemsPerPage+''

            if( JSON.stringify(beforeQuery) !== JSON.stringify(newQuery) ){
                this.$router.replace({
                    name: this.$route.name,
                    query: newQuery
                })
            }
        },
    },
};
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }

    /* work with scoped */
    /* /deep/ .v-input__prepend-outer {
        margin-top: 0px !important;
    } */
</style>
