<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn rounded class="ml-3" x-small color="primary"
                @click="clickCrud('create')"
                v-if="!readMode && !tieneAlta"
                :disabled="!itemsLoaded"
            >
                <v-icon small>mdi-plus</v-icon>&nbsp;Nuevo
            </v-btn>
            <EscalaHistorial :IdAtencion="IdAtencion" :Atencion="Atencion" ref="EscalaHistorial"/>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-filtering
                disable-pagination
                disable-sort
                :loading="loading"
            >
                <template v-slot:[`item.nombreSubescala`]="{ item }">
                    <div v-for="detalle in item.escalaDetalles" :key="detalle.IdEscalaAtencionDetalle">
                        <v-chip x-small dark v-if="detalle.IdSubescala === 1" :color="getColorDownton(detalle.Puntaje)">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 2" :color="getColorNorton(detalle.Puntaje)">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 3" :color="getColorHumpty(detalle.Puntaje)">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 4" :color="getColorBraden(detalle.Puntaje)">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 5" :color="getColorAldrete(detalle.Puntaje)">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 6" :color="getColorBPS(detalle.Puntaje)">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 7" :color="getColorGlasgow(detalle.Puntaje)">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 8" class="primary">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 9" :color="getColorApgar(detalle.Puntaje)">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 10" :color="getColorSilverman(detalle.Puntaje)">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 11" :color="getColorCapurro(detalle.Puntaje)">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 12" class="primary">{{ detalle.nombreSubescala }}</v-chip>

                        <v-chip x-small dark v-if="detalle.IdSubescala === 13" class="primary">{{ detalle.nombreSubescala }}</v-chip>

                        <v-chip x-small dark v-if="detalle.IdSubescala === 14" class="primary">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 15" class="primary">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 16" class="primary">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 17" class="primary">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 18" :color="getColorLPP(detalle.Puntaje)">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 19" :color="getColorPIPP(detalle.Puntaje)">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 20" :color="getColorTISS(detalle.Puntaje)">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 21" class="primary">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 22" class="primary">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 23" class="primary">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 24" class="primary">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 25" class="primary">{{ detalle.nombreSubescala }}</v-chip>
                    </div>

                </template>

                <template v-slot:[`item.Puntaje`]="{ item }">
                    <div v-for="detalle in item.escalaDetalles" :key="detalle.IdEscalaAtencionDetalle">
                        <v-chip x-small dark v-if="detalle.IdSubescala === 1" :color="getColorDownton(detalle.Puntaje)">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 2" :color="getColorNorton(detalle.Puntaje)">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 3" :color="getColorHumpty(detalle.Puntaje)">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 4" :color="getColorBraden(detalle.Puntaje)">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 5" :color="getColorAldrete(detalle.Puntaje)">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 6" :color="getColorBPS(detalle.Puntaje)">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 7" :color="getColorGlasgow(detalle.Puntaje)">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 8" class="primary">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 9" :color="getColorApgar(detalle.Puntaje)">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 10" :color="getColorSilverman(detalle.Puntaje)">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 11" :color="getColorCapurro(detalle.Puntaje)">{{ detalle.Puntaje }} S.</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 12" class="primary">{{ detalle.Puntaje }}</v-chip>

                        <v-chip small dark v-if="detalle.IdSubescala === 13" class="primary">{{ romanos(detalle.Puntaje) }}</v-chip>

                        <v-chip x-small dark v-if="detalle.IdSubescala === 14" class="primary">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 15" class="primary">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 16" class="primary">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 17" class="primary">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 18" :color="getColorLPP(detalle.Puntaje)">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 19" :color="getColorPIPP(detalle.Puntaje)">{{ detalle.Puntaje }}</v-chip>

                        <v-chip x-small dark v-if="detalle.IdSubescala === 20" :color="getColorTISS(detalle.Puntaje)">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 21" class="primary">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 22" class="primary">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 23" class="primary">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 24" class="primary">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 25" class="primary">{{ detalle.Puntaje }}</v-chip>
                    </div>
                </template>
                <!-- <template v-slot:[`item.Comentario`]="{ item }">
                    <div v-for="detalle in item.escalaDetalles" :key="detalle.IdEscalaAtencionDetalle">
                        {{ detalle.Comentario }}
                    </div>
                </template> -->
                <template v-slot:[`item.actions`]="{ item}" >
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                            >
                                 <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="clickCrud('show', item )">
                                <v-list-item-title>
                                    <v-icon small left>mdi-eye</v-icon>
                                        Ver
                                    </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item )" v-if="!readMode && !item.FechaCierre && esEditable(item) && !tieneAlta">
                                <v-list-item-title class="success--text">
                                    <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                        Editar
                                </v-list-item-title>
                            </v-list-item>
                            <!-- <v-list-item @click="generatePdf(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - DINAMICO
                                </v-list-item-title>
                            </v-list-item> -->
                            <v-list-item v-if="paciente.EsAdultoEscala && item.IdEscala === 1" @click="generateDownton(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - Downton
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="paciente.EsPediatricoEscala && item.IdEscala === 1" @click="generateHumpty(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - Humpty Dumpty
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="paciente.EsAdultoEscala && item.IdEscala === 2" @click="generateNorton(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - Norton
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="paciente.EsPediatricoEscala && item.IdEscala === 2" @click="generateBraden(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - Braden Q
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.IdEscala === 3" @click="generateAldrete(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - Aldrete
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.IdEscala === 4" @click="generateBPS(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - BPS
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.IdEscala === 5" @click="generateGlasgow(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - Glasgow
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.IdEscala === 6" @click="generateSteward(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - Steward
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.IdEscala === 7" @click="generateApgar(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - Apgar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.IdEscala === 8" @click="generateSilverman(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - Silverman
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.IdEscala === 9" @click="generateCapurro(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - Capurro
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.IdEscala === 10" @click="generateEcog(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - Ecog
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.IdEscala === 11" @click="generateBromage(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - Bromage
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.IdEscala === 12" @click="generateRamsay(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - Ramsay
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.IdEscala === 13" @click="generateRichmond(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - Richmond
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.IdEscala === 14" @click="generateEva(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - EVA
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.IdEscala === 15" @click="generateMaddox(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - Maddox
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.IdEscala === 16" @click="generateLPP(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - LPP en UCI
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.IdEscala === 17" @click="generatePIPP(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - PIPP
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.IdEscala === 18" @click="generateTiss(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir - TISS-28
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item )" v-if="!readMode && !item.FechaCierre && esEditable(item) && !tieneAlta">
                                <v-list-item-title class="error--text">
                                    <v-icon small class="error--text" left>mdi-delete</v-icon>
                                    Eliminar
                                </v-list-item-title>
                            </v-list-item>

                        </v-list>
                    </v-menu>
                </template>
            </v-data-table>
        </v-card-text>

    </v-card>
</template>

<script>
import { success } from 'toastr';
import EscalaHistorial from './EscalaHistorial.vue'

export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },

    components: {
        EscalaHistorial
    },

    data() {
        return {
            icon: 'mdi-ruler',
            title: 'ESCALAS',
            loading: false,
            apiResource: `/enfermeria/escaladetalle`,

            headers: [
                { text: 'ID', value: 'IdEscalaAtencion', align: 'center' },
                // { text: 'ID Escala', value: 'IdEscala' },
                { text: 'Nombre General', value: 'nombreEscala' },
                { text: 'Escala', value: 'nombreSubescala', align: 'center' },
                { text: 'Puntaje', value: 'Puntaje', align: 'center', width: '80px' },
                // { text: 'Comentario', value: 'Comentario', align: 'center'},
                { text: 'Fecha Registro', value: 'FechaRegistro', align: 'center' },
                { text: 'Servicio', value: 'servicioIngreso', align: 'center' }, //Consultorio
                { text: 'Usuario', value: 'nombreUsuario' },
                { text: 'Acciones', value: 'actions', align: 'center' },
            ],

            items: [],
            itemsLoaded: false,

            form: new Form({

            })
        }
    },

    mounted() {
        this.getData()
    },

    computed:{
        paciente(){
            return this.Atencion.Paciente
        },
        tieneAlta(){
            return this.Atencion.TieneAlta
        },
    },

    methods: {
        clickCrud(action='create', item=null){
            this.$emit('click:crud', {action, item})
        },
        romanos(num) {
            const romanNumerals = [
                    { value: 4, symbol: 'IV' },
                    { value: 3, symbol: 'III' },
                    { value: 2, symbol: 'II' },
                    { value: 1, symbol: 'I' },
                ];

                for (const { value, symbol } of romanNumerals) {
                if (num >= value) {
                    return symbol;
                }
            }
            return ''; // Si el número no está en el rango, devuelve una cadena vacía
        },
        getColorDownton(puntaje) {
            if (puntaje >= 3) return 'red';
            else if (puntaje == 1 || puntaje == 2 ) return 'orange';
            else return 'green';
        },
        getColorNorton(puntaje) {
            if (puntaje >= 15) return 'green';
            else if (puntaje <=14 && puntaje >= 12 ) return 'orange';
            else return 'red';
        },
        getColorHumpty(puntaje) {
            if (puntaje >= 12) return 'red';
            else if (puntaje <=11 && puntaje >= 7 ) return 'orange';
            else return 'green';
        },
        getColorBraden(puntaje) {
            if (puntaje >= 15) return 'green';
            else if (puntaje == 13 || puntaje == 14 ) return 'orange';
            else return 'red';
        },
        getColorAldrete(puntaje) {
            if (puntaje >= 9) return 'green';
            else return 'red';
        },
        getColorBPS(puntaje) {
            if (puntaje <= 5) return 'green';
            else if (puntaje == 6 || puntaje == 7 ) return 'orange';
            else return 'red';
        },
        getColorGlasgow(puntaje) {
            if (puntaje >= 14) return 'green';
            else if (puntaje >= 9 && puntaje <= 13 ) return 'orange';
            else return 'red';
        },
        getColorApgar(puntaje) {
            if (puntaje >= 7) return 'green';
            else if (puntaje >= 4 && puntaje <= 6 ) return 'orange';
            else return 'red';
        },
        getColorSilverman(puntaje) {
            if (puntaje <= 3) return 'green';
            else if (puntaje >= 4 && puntaje <= 6 ) return 'orange';
            else return 'red';
        },
        getColorCapurro(puntaje) {
            if (puntaje >= 42) return 'yellow';
            else if (puntaje >= 37 && puntaje <= 41 ) return 'green';
            else if (puntaje == 35 || puntaje == 36 ) return 'orange';
            else if (puntaje >= 32 && puntaje <= 34 ) return 'brown';
            else return 'red';
        },


        //para lpp PARA DEFINIR RANGO
        getColorLPP(puntaje) {
            if (puntaje <= 6) return 'green';
            else if (puntaje >= 7 && puntaje <= 15 ) return 'orange';
            else return 'red';
        },

        getColorPIPP(puntaje) {
            if (puntaje <= 6) return 'green';
            else if (puntaje >= 7 && puntaje <= 15 ) return 'orange';
            else return 'red';
        },

        getColorTISS(puntaje) {
            if (puntaje <= 9) return 'green';
            else if (puntaje >= 10 && puntaje <= 19 ) return 'orange';
            else if (puntaje >= 20 && puntaje <= 39 ) return 'brown';
            else return 'red';
        },
        esEditable(item) {
            if (!this.items || this.items.length === 0) {
                return false; // No hay registros disponibles
            }

            // Mapear los registros para obtener el IdEscalaAtencion más alto por cada IdSubescala
            let maxIdsPorSubescala = {};

            this.items.forEach((registro) => {
                registro.escalaDetalles.forEach((detalle) => {
                    const subescala = detalle.IdSubescala;
                    const escalaAtencion = registro.IdEscalaAtencion;

                    // Si no existe o encontramos un IdEscalaAtencion más alto, actualizamos
                    if (!maxIdsPorSubescala[subescala] || escalaAtencion > maxIdsPorSubescala[subescala]) {
                        maxIdsPorSubescala[subescala] = escalaAtencion;
                    }
                });
            });

            // Verificar si el item actual tiene el IdEscalaAtencion más alto para su IdSubescala
            return item.escalaDetalles.some(
                (detalle) => maxIdsPorSubescala[detalle.IdSubescala] === item.IdEscalaAtencion
            );
        },
        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    // itemsPerPage: this.itemsPerPage,
                    // page: this.page,
                    IdAtencion: this.IdAtencion,
                    IdEmerHosp: this.Atencion.EmerHosp?.Atencion.IdAtencion
                }
                const {data} = await axios.get(`${this.apiResource}`, {params})
                // const {data} = await this.form.get("/enfermeria/escaladetalle", {params})
                this.items = data.data
                this.itemsLoaded = true

            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdEscalaAtencion==item.IdEscalaAtencion)
                // this.items.splice(index, 1, item)
                this.getData()
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdEscalaAtencion==item)
                this.items.splice(index, 1)
            }else{
                //this.items.unshift(item)
                //this.items.push(item)
                this.getData()
            }
        },
        generatePdf(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/generar-pdf`;
            window.open(url, '_blank');
        },
        generateDownton(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaDownton`
            window.open(url, '_blank');
        },
        generateHumpty(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaHumpty`
            window.open(url, '_blank');
        },
        generateNorton(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaNorton`
            window.open(url, '_blank');
        },
        generateBraden(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaBraden`
            window.open(url, '_blank');
        },
        generateAldrete(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/aldrete`
            window.open(url, '_blank');
        },
        generateBPS(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaBPS`
            window.open(url, '_blank');
        },
        generateGlasgow(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaGlasgow`
            window.open(url, '_blank');
        },
        generateSteward(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaSteward`
            window.open(url, '_blank');
        },
        generateApgar(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaApgar`
            window.open(url, '_blank');
        },
        generateSilverman(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaSilverman`
            window.open(url, '_blank');
        },
        generateCapurro(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaCapurro`
            window.open(url, '_blank');
        },
        generateEcog(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaEcog`
            window.open(url, '_blank');
        },
        generateBromage(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaBromage`
            window.open(url, '_blank');
        },
        generateRamsay(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaRamsay`
            window.open(url, '_blank');
        },
        generateRichmond(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaRichmond`
            window.open(url, '_blank');
        },
        generateEva(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaEva`
            window.open(url, '_blank');
        },
        generateMaddox(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaMaddox`
            window.open(url, '_blank');
        },
        generateLPP(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaLPP`
            window.open(url, '_blank');
        },
        generatePIPP(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaPIPP`
            window.open(url, '_blank');
        },
        generateTiss(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/escalaTiss`
            window.open(url, '_blank');
        },

    }
}
</script>

<style scoped>

.yellow {
  background-color: yellow;
}

.green {
  background-color: green;
}
.brown {
  background-color: brown;
}
.orange {
  background-color: orange;
}

.red {
  background-color: red;
}
</style>
