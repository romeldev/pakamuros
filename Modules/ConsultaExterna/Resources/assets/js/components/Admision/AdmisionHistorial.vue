<template>
    
    <v-card outlined :loading="loading">
        <v-card outlined class="card-fixed-size">
         <v-card-subtitle class="d-flex py-2">
            <b>HISTORIAL</b>
            <v-spacer></v-spacer>
            <v-icon small @click="$emit('click:search')">mdi-reload</v-icon>
        </v-card-subtitle> 
        <v-divider class="ma-0"></v-divider> 
        <v-card-text  class="pa-3">
           

            <!-- <v-data-table dense
                :headers="headers"
                :items="items"
                hide-default-footer
                disable-filtering
                disable-pagination
                disable-sort
                fixed-header
                hide-default-header
                height="120px"
            >
                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm')  height="123"}}
                </template>
            </v-data-table> -->

            <v-virtual-scroll
                :items="items"
                :item-height="40"
                height="139"
            >
                    <template v-slot:default="{ item }">
                        <v-list-item link :class="mayorAHoy(item.Fecha)? 'red lighten-4': 'grey lighten-3'" dense>
                            <v-list-item-content>
                                <v-list-item-title>{{ item.Servicio }}</v-list-item-title>
                                <v-list-item-subtitle class="d-flex">
                                    {{ $moment(item.Fecha).format('DD/MM/YYYY HH:mm') }}
                                    <v-spacer></v-spacer>
                                    <v-chip x-small class="success" v-if="item.Atendido">Atendido</v-chip>
                                    <!-- <v-chip x-small :color="item.Estado.Color" dark>{{ item.Estado.Descripcion }}</v-chip> -->
                                </v-list-item-subtitle>
                            </v-list-item-content>
                        </v-list-item>
                    </template>
           
            </v-virtual-scroll>
        </v-card-text>
    </v-card>
    </v-card>

</template>

<script>
export default {
    props: {
        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false }
    },

    data() {
        return {
            headers: [
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Servicio', value: 'Servicio' },
            ]
        }
    },

    methods: {
        mayorAHoy(value){
            const now = this.$moment()
            // const now = this.$moment('2023-12-12T16:30:00.000000Z')
            const fecha = this.$moment(value)
            //compara si la fecha (solo fecha sin tener en cuenta la hora) es menor o igual a now
            return !fecha.isSameOrBefore(now, 'day')
        }
    }
}
</script>

<style scoped>
    .v-list-item__content {
        padding: 0px 0px 0px 0px !important;
    }
</style>
<style scoped>
.card-fixed-size {
  height: 200px; /* Define una altura fija para ambas tarjetas */
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}
</style>