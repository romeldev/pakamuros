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
                <v-icon small left>mdi-plus</v-icon> Nuevo
            </v-btn>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.nombreSubescala`]="{ item }">
                    <div v-for="detalle in item.escalaDetalles" :key="detalle.IdEscalaAtencionDetalle">
                        <v-chip x-small dark v-if="detalle.IdSubescala === 1" :color="getColorDownton(detalle.Puntaje)">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 2" :color="getColorNorton(detalle.Puntaje)">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 3" :color="getColorHumpty(detalle.Puntaje)">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 4" :color="getColorBraden(detalle.Puntaje)">{{ detalle.nombreSubescala }}</v-chip>
                    </div>

                </template>

                <template v-slot:[`item.Puntaje`]="{ item }">
                    <div v-for="detalle in item.escalaDetalles" :key="detalle.IdEscalaAtencionDetalle">
                        <v-chip x-small dark v-if="detalle.IdSubescala === 1" :color="getColorDownton(detalle.Puntaje)">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 2" :color="getColorNorton(detalle.Puntaje)">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 3" :color="getColorHumpty(detalle.Puntaje)">{{ detalle.Puntaje }}</v-chip>
                        <v-chip x-small dark v-if="detalle.IdSubescala === 4" :color="getColorBraden(detalle.Puntaje)">{{ detalle.Puntaje }}</v-chip>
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
                            <v-list-item @click="clickCrud('edit', item )" v-if="!readMode && !item.FechaCierre">
                                <v-list-item-title class="success--text">
                                    <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                        Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="paciente.EsAdultoEscala && item.IdEscala === 1" @click="generateCaidasA(item)">
                                <v-list-item-title class="indigo--text">
                                    <v-icon small class="indigo--text" left>mdi-human-wheelchair</v-icon>
                                    Riesgos de caídas
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="paciente.EsPediatricoEscala && item.IdEscala === 1" @click="generateCaidasP(item)">
                                <v-list-item-title class="cyan--text">
                                    <v-icon small class="cyan--text" left>mdi-human-wheelchair</v-icon>
                                    Riesgos de caídas
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item )" v-if="!readMode && !item.FechaCierre">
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

export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },

    components: {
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
                { text: 'Escala', value: 'nombreEscala' },
                { text: 'Sub Escala', value: 'nombreSubescala', align: 'center' },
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
        generateCaidasA(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/caidasAdultos`
            window.open(url, '_blank');
        },
        generateCaidasP(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/caidasPediatricos`
            window.open(url, '_blank');
        },

    }
}
</script>

<style scoped>
.green {
  background-color: green;
}

.orange {
  background-color: orange;
}

.red {
  background-color: red;
}

</style>
