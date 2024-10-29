<template>
    <v-card>
        <v-card-subtitle>
            <fieldset>
                <legend class="full-width">
                <v-row>
                    <v-col cols="auto">
                        <v-chip small label outlined>
                            <v-icon left>{{ icon }}</v-icon>
                            {{ title }}
                        </v-chip>
                        <v-btn text class="font-weight-bold font-custom control-label"
                            :color="isVisible ? 'error' : 'primary'"
                            @click="toggleVisibility"
                            dark>
                            <strong>{{ isVisible ? '- ' : '+ ' }}</strong>Filtros
                        </v-btn>

                    </v-col>
                    <v-spacer></v-spacer>
                </v-row>
            </legend>
            <v-row v-if="isVisible" dense>

                <!-- BuscarTexto / BuscarPor -->
                <v-col cols="12" sm="12" md="5">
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
                <!-- IdMedico -->
                <v-col cols="8" sm="9" md="5">
                    <v-autocomplete dense outlined clearable
                        :items="medicos"
                        label="Profesional de la Salud"
                        v-model="form.IdMedico"
                        hide-details="auto"
                        :error="form.errors.has('IdMedico')"
                        :error-messages="form.errors.get('IdMedico')"
                        @change="getData()"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="4" sm="3" md="2">
                    <v-checkbox dense clearable outlined
                        true-value="1" class="custom-checkbox"
                        false-value="0"
                        label="Con Orden"
                        v-model="form.SoloConOrdenes"
                        hide-details="auto"
                        :error="form.errors.has('SoloConOrdenes')"
                        :error-messages="form.errors.get('SoloConOrdenes')"
                        @change="getData()"
                    ></v-checkbox>
                </v-col>
                <!-- DesdeFecha -->
                <v-col cols="6" sm="6" md="3">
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
                <v-col cols="6" sm="6" md="3">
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

                <v-col cols="10" sm="9" md="3">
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
                <v-col cols="2" sm="3" md="3">
                    <v-btn fab small @click="getData()" :loading="loading" class="primary">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>
                </v-col>
            </v-row>
            </fieldset>
        </v-card-subtitle>

        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        :loading="loading"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        class="elevation-2 rounded"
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
                                <v-icon> mdi-arrow-right-bold-circle </v-icon>
                            </v-btn>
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
                    total-visible="7"
                    @input="getData(false)"
                ></v-pagination>
                </v-col>
            </v-row>

        </v-card-text>

        <!-- <v-card-actions>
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
        </v-card-actions> -->
    </v-card>
</template>

<script>
import { mapState } from 'vuex';

export default {

    data() {
        return {
            loading: false,
            icon: "mdi-file-document",
            title: "ÓRDENES MÉDICAS - CE",
            apiResource: "/ce/atencion/ordenes-medicas/records",
            isVisible: true,  //Controla la visibilidad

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
                { text: "N° Cuenta", value: "IdCuentaAtencion", align: "center" },
                { text: "N° Archivo", value: "NumeroArchivo", align: "center" },
                { text: "N° Historia", value: "NumeroHistoria", align: "center" },
                { text: "Paciente", value: "Paciente", align: "center" },
                { text: "Consultorio Ingreso", value: "ServicioIngreso", align: "center" },
                { text: "Médico Ingreso", value: "MedicoIngreso", align: "center" },
                { text: "Fecha Consulta", value: "FechaIngreso", align: "center" },
                { text: "Interconsultas", value: "Interconsultas", align: "center" },
                { text: "Solicitudes", value: "Recetas", align: "center" },
                { text: "Destino", value: "DestinoAtencion", align: "center" },
                { text: "Observacion", value: "Observaciones", align: "center" },
                { text: "Acciones", align: "center", value: "actions", with: "50px" },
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
        toggleVisibility() {
            this.isVisible = !this.isVisible; // Cambia la visibilidad
        },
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
    .custom-checkbox >>> .v-label {
        /* padding-bottom: 0 !important; */

        margin-bottom: 0px !important;
    }
</style>
