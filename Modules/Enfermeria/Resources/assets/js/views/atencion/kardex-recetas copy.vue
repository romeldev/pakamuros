<template>
    <v-card class="m-2" tile outlined :loading="loading">
        <v-card-title>
            <v-row>
                <v-col cols="4">
                    <v-text-field dense outlined
                        type="datetime-local"
                        label="Desde"
                        v-model="filtro.FechaInicio"
                        hide-details="auto"
                        :error="filtro.errors.has('FechaInicio')"
                        :error-messages="filtro.errors.get('FechaInicio')"
                    ></v-text-field>
                </v-col>
                <v-col cols="4">
                    <v-text-field dense outlined
                        type="datetime-local"
                        label="Hasta"
                        v-model="filtro.FechaFin"
                        hide-details="auto"
                        :error="filtro.errors.has('FechaFin')"
                        :error-messages="filtro.errors.get('FechaFin')"
                    ></v-text-field>
                </v-col>
                <v-col cols="4">
                    <v-select dense outlined
                        :items="meta.listaKardex"
                        label="Kardex"
                        v-model="filtro.IdKardex"
                        hide-details="auto"
                        :error="filtro.errors.has('IdKardex')"
                        :error-messages="filtro.errors.get('IdKardex')"
                        append-outer-icon="mdi-magnify"
                        @click:append-outer="getKardexRecetas()"
                    ></v-select>
                </v-col>
            </v-row>
        </v-card-title>

        <v-card-text>

            <table width="100%" border="1">
                <thead>
                    <tr class="text-center">
                        <!-- <th class="th-fixed">Receta</th> -->
                        <th class="th-fixed">Medicamento</th>
                        <th class="th-fixed">Via</th>
                        <th class="th-fixed">Dosis</th>
                        <th class="th-fixed">Frecuencia</th>
                        <th class="th-fixed">Cantidad</th>


                        <th v-for="(fecha, key) in fechas" :key="key">
                            {{ $moment(fecha).format('DD/MM/YYYYY') == $moment().format('DD/MM/YYYYY')? 'HOY': 'OTRO' }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <template v-for="(receta, key) in kardexRecetas">
                        <!-- <tr :key="`${key}`">
                            <td :rowspan="receta.Detalles.length+1" class="text-center">
                                {{ receta.IdReceta }} <br>
                                {{ receta.Fecha | moment('DD/MM/YYYYY') }}
                            </td>
                        </tr> -->

                        <tr v-for="(detalle, indexDetalle) in receta.Detalles" :key="`${key}-${indexDetalle}`">
                            <!-- <td>receta</td> -->
                            <td>{{ detalle.Item }}</td>
                            <td>{{ detalle.Via }}</td>
                            <td class="text-center">{{ detalle.Dosis }}</td>
                            <td>{{ detalle.Frecuencia }}</td>
                            <td class="text-center">{{ detalle.CantidadPedida }}</td>


                            <td v-for="(fecha, key) in fechas" :key="key"
                                @contextmenu="openMenuRegistro($event, fecha, detalle)"
                            >
                                <KardexRegistroList
                                    :items="detalle.KardexRegistros.filter(x => $moment(x.Fecha).format('YYYY-MM-DD') === $moment(fecha).format('YYYY-MM-DD'))"
                                    @click:crud="$refs.KardexRegistroForm.open($event)"
                                />
                            </td>
                        </tr>
                    </template>

                </tbody>
            </table>
        </v-card-text>

        <KardexRegistroForm ref="KardexRegistroForm" @submited="handleKardexRegistroForm" />
        <MenuRegistro ref="MenuRegistro" @click:create="$refs.KardexRegistroForm.open({ action: 'create', item: $event})"/>
    </v-card>
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import MenuRegistro from '../../components/Kardex/MenuRegistro.vue'
import KardexRegistroForm from '../../components/Kardex/KardexRegistroForm.vue'
import KardexRegistroList from '../../components/Kardex/KardexRegistroList.vue'
export default {

    components: {
        MenuRegistro,
        KardexRegistroForm,
        KardexRegistroList,
    },

    data() {
        return {
            kardexRecetas: [],
            loading: false,

            filtro: new Form({
                FechaInicio: this.$moment().subtract(1, 'days').hour(20).minute(30).format('YYYY-MM-DD HH:mm'),
                FechaFin: this.$moment().hour(20).minute(30).format('YYYY-MM-DD HH:mm'),
                IdKardex: 1,
            }),

            meta: {
                listaKardex: []
            },
        }
    },

    mounted() {
        this.getKardexRecetas()
    },

    computed: {
        ...mapState({
            atencion: (state) => state.enfermeria.atencion.atencion,
        }),

        fechas() {
            let hoy = this.$moment().format('YYYY-MM-DD')
            let items = []
            for (let index = 20; index >= 0; index--) {
                items.push(this.$moment(hoy).subtract(index, 'days'))
            }
            return items;
        },

        IdAtencion() {
            return this.atencion.IdAtencion
        },
    },

    methods: {
        handleCreateMenuRegistro(item) {
            // dd('handleCreateMenuRegistro', item)
            this.$refs.KardexRegistroForm.open({ action: 'create', item})
        },

        handleKardexRegistroForm({action, item}) {
            // console.log('handleKardexRegistroForm', data)
            if(action=='create'){
                let receta = this.kardexRecetas.find(x => x.IdReceta == item.IdRecurso)
                let detalle = receta.Detalles.find(x => x.IdItem == item.IdItem)
                detalle.KardexRegistros.push(item)
            }

            if(action=='delete'){
                let receta = this.kardexRecetas.find(x => x.IdReceta == item.IdRecurso)
                let detalle = receta.Detalles.find(x => x.IdItem == item.IdItem)
                const index = detalle.KardexRegistros.findIndex(x => x.IdRegistro == item.IdRegistro)
                detalle.KardexRegistros.splice(index, 1)
            }

            if(action=='edit'){
                let receta = this.kardexRecetas.find(x => x.IdReceta == item.IdRecurso)
                let detalle = receta.Detalles.find(x => x.IdItem == item.IdItem)
                const index = detalle.KardexRegistros.findIndex(x => x.IdRegistro == item.IdRegistro)
                detalle.KardexRegistros.splice(index, 1, item)
            }
        },

        openMenuRegistro(e, fecha, detalle, index) {
            e.preventDefault()

            const data = {
                x: e.clientX,
                y: e.clientY,
                index: index,

                IdRegistro: null,
                IdKardex: 1,
                TipoRecurso: 'RecetaDetalleFarm',
                IdRecurso: detalle.IdReceta,
                IdItem: detalle.IdItem,
                IdEmpleado: this.$store.getters.GET_USER_ID,
                Fecha: fecha,
                Hora: this.$moment().format('HH:mm'),
                Cantidad: parseInt(detalle.Dosis),
            }
            this.$refs.MenuRegistro.open(data)
        },

        async getKardexRecetas() {
            try {
                this.loading = true
                const params = {
                    FechaInicio: this.filtro.FechaInicio,
                    FechaFin: this.filtro.FechaFin,
                    IdAtencion: this.IdAtencion
                }
                const { data } = await axios.get(`/enfermeria/kardex-recetas`, {params})
                this.kardexRecetas = data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo obtener los datos del kardex de recetas')
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style scoped>
    /* .th-fixed {
        position: sticky;
        top: 0;
        background-color: red;
    } */

    th {
        position: sticky;
        top: 0;
        background-color: white;
    }
</style>
