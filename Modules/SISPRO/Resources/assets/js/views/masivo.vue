<template>
    <v-card class="elevation-0">

        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
            <span>{{ title }}</span>

            <v-spacer></v-spacer>
            <v-chip color="error" label text-color="white" v-if="!$user().IdMedico">
                <v-icon left>mdi-alert</v-icon>
                Solo profesionales de la salud
            </v-chip>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-row class="ma-0">
            <!-- Desde -->
            <v-col cols="6" sm="6" md="3">
                <v-text-field dense outlined
                    type="date" clearable
                    label="Desde"
                    v-model="filtro.Desde"
                    hide-details="auto"
                    :error="filtro.errors.has('Desde')"
                    :error-messages="filtro.errors.get('Desde')"
                    @keyup.enter="getData()"
                ></v-text-field>
            </v-col>
            <!-- Hasta -->
            <v-col cols="6" sm="6" md="3">
                <v-text-field dense outlined
                    type="date" clearable
                    label="Hasta"
                    v-model="filtro.Hasta"
                    hide-details="auto"
                    :error="filtro.errors.has('Hasta')"
                    :error-messages="filtro.errors.get('Hasta')"
                    @keyup.enter="getData()"
                ></v-text-field>
            </v-col>
            <!-- IdServicio -->
            <v-col cols="10" sm="10" md="4">
                <v-autocomplete dense outlined
                    :items="serviciosCE"
                    label="Consultorio" clearable
                    v-model="filtro.IdServicio"
                    hide-details="auto"
                    :error="filtro.errors.has('IdServicio')"
                    :error-messages="filtro.errors.get('IdServicio')"
                    @change="getData()"
                ></v-autocomplete>
            </v-col>
            <v-col cols="2" sm="2" md="2">
                <v-btn color="primary" small fab @click="getData()">
                    <v-icon>mdi-magnify</v-icon>
                </v-btn>
            </v-col>


        <v-col cols="12" class="mt-n3" tile flat>
            <v-toolbar
                color="#00609A"
                dark
                flat class="mb-0 rounded"
                dense
            >
                <v-tabs v-model="tab">
                    <v-tabs-slider color="yellow"></v-tabs-slider>

                    <v-tab>
                        <v-icon left>mdi-inbox-full</v-icon>
                        PENDIENTES
                    </v-tab>
                    <v-tab>
                        <v-icon left>mdi-text-box-check</v-icon>
                        GENERADOS
                    </v-tab>
                </v-tabs>
            </v-toolbar>
        </v-col>
    </v-row>

    <v-card-text class="pa-0 mt-n2">
            <v-tabs-items v-model="tab">
                <v-tab-item eager>
                    <Pendientes
                        ref="Pendientes"
                        :loading="loading"
                        :items="pendientes"
                        @click:crud="openFuaForm"
                        :generating="generating"
                        @click:masivo="openGenerarMasivo"
                    />
                </v-tab-item>
                <v-tab-item eager>
                    <Generados
                        ref="Generados"
                        :loading="loading"
                        :items="generados"
                        @confirm:delete="handleConfirmDelete"
                    />
                </v-tab-item>
            </v-tabs-items>
        </v-card-text>

        <FuaForm ref="FuaForm" @submited="handleFuaForm"/>

    </v-card>
</template>

<script>
import { mapState } from 'vuex'
import Pendientes from '../components/Masivo/Pendientes.vue'
import Generados from '../components/Masivo/Generados.vue'
import FuaForm from './../components/Fua/FuaForm.vue'

export default {
    components: {
        Pendientes,
        Generados,
        FuaForm,
    },

    data () {
        return {
            icon: 'mdi-layers-triple',
            title: 'FUA MASIVO',
            tab: 0,
            text: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
            filtro: new Form({
                Desde: this.$moment().format('YYYY-MM-DD'),
                Hasta: this.$moment().format('YYYY-MM-DD'),
                IdServicio: null,
                // Desde: '2024-01-01',
                // Hasta: '2024-04-30',
                // IdServicio: 169,
            }),

            pendientes: [],
            generados: [],
            loading: false,

            generating: [],
        }
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios.sort((a, b) => a.text.localeCompare(b.text)),
        }),

        serviciosCE() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio == 1)
        },
    },

    mounted() {
        // this.getData()
    },

    methods: {
        async openGenerarMasivo(atenciones) {
            const IdResponsableFinal = this.$user().IdEmpleado
            for(const atencion of atenciones)
            {
                await this.autoGenerate(atencion.IdAtencion, IdResponsableFinal)
            }

            this.$refs.Pendientes.masivoCancelar()
        },


        async handleConfirmDelete(item) {
            item.IdFua = null
            item.Responsable = null
            this.pendientes.unshift(item)
            const index = this.generados.findIndex(x => x.IdAtencion == item.IdAtencion)
            this.generados.splice(index, 1)
        },

        openFuaForm(data) {
            if(data.payload.AutoGenerate) {
                const IdAtencion = data.item.IdAtenciones[0];
                const IdResponsableFinal = data.payload.IdResponsableFinal
                this.autoGenerate(IdAtencion, IdResponsableFinal)
            }else {
                this.$refs.FuaForm.open(data)
            }
        },

        async handleFuaForm(data) {
            const fua = data.item
            const atencion = this.pendientes.find(x => x.IdAtencion == fua.IdAtencion)
            atencion.IdFua = fua.IdFua
            atencion.Responsable = fua.Responsable

            this.generados.unshift(atencion)
            const index = this.pendientes.findIndex(x => x.IdAtencion == atencion.IdAtencion)
            this.pendientes.splice(index, 1)
        },

        async getItem(IdFua) {
            try {
                const params = { IdFua }
                const {data} = await this.filtro.get('/sis/masivo/buzon/item', {params})
                return data.data
            } catch (error) {
                return null
            }
        },

        async getData() {

            try {
                this.loading = true
                const params = {
                    ...this.filtro.data(),
                }
                const {data} = await this.filtro.get('/sis/masivo/buzon', {params})
                this.pendientes = data.Pendientes
                this.generados = data.Generados
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al cargar el buzon de FUA pendientes')
            } finally {
                this.loading = false
            }
        },

        async autoGenerate(IdAtencion, IdResponsableFinal) {
            try {
                this.generating.push(IdAtencion)

                const res = await axios.get(`/sis/fuas/build/data`, {params: {
                    IdAtenciones: [IdAtencion],
                    IdResponsableFinal: IdResponsableFinal,
                }})
                const fuaData = res.data.data

                const res2 = await axios.post('/sis/fuas', fuaData)
                const fua = res2.data.data
                this.handleFuaForm({action:'create', item: fua})

            } catch (error) {
                if(error.response.status == 422) {
                    const errors = error.response.data.errors
                    let item = this.pendientes.find(x => x.IdAtencion == IdAtencion)
                    item.errors = errors
                }else {
                    this.$toast('error', 'Ocurrio un error al generar el FUA')
                }
            } finally {
                this.generating = this.generating.filter(x => x != IdAtencion)
            }
        }
    }

}
</script>

<style>

</style>
