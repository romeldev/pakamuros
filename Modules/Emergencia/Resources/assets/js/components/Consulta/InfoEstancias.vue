<template>
    <v-card outlined :loading="loading">
        <v-card-subtitle class="d-flex py-2">
            <v-icon v-if="icon" left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn icon small @click="expand=!expand">
                <v-icon>{{ expand? 'mdi-menu-up': 'mdi-menu-down' }}</v-icon>
            </v-btn>
        </v-card-subtitle>
        <v-divider class="my-0"></v-divider>

        <v-card-text v-show="expand" class="pa-0">
           <v-list class="py-0" dense>
                <v-list-item-group v-model="itemGroup" color="orange">
                    <v-list-item three-line
                        v-for="(item, key) in estancias"
                        :key="key"
                    >
                        <v-list-item-content>
                            <v-list-item-title>{{item.Servicio}}</v-list-item-title>
                            <v-list-item-subtitle>
                                {{ item.MedicoOrdena }}
                            </v-list-item-subtitle>
                            <v-list-item-subtitle>
                                {{ item.FechaHoraOcupacion | moment('DD/MM/YYYY HH:mm') }}
                            </v-list-item-subtitle>
                        </v-list-item-content>
                    </v-list-item>
                </v-list-item-group>
           </v-list>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        estancias: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
    },

    data() {

        return {
            icon: 'mdi-home-thermometer',
            title: 'ESTANCIA',
            expand: true,
            itemGroup: null,
            estancia: null,
        }
    },

    watch: {
        itemGroup(value) {
            if( value!=undefined ) {
                const estanciaTmp = this.estancias[value]
                if(this.estancia==null || (this.estancia.IdEstanciaHospitalaria != estanciaTmp.IdEstanciaHospitalaria) ){
                    this.estancia = estanciaTmp
                    this.selectEstancia()
                }
            }
        }
    },


    methods: {
        selectFirst() {
            this.itemGroup = 0
        },

        selectEstancia() {
            this.$emit('click:select', {estancia: this.estancia})
        },
    },
}
</script>

<style scoped>
    .list-items {
        list-style: none;
        padding-top: 12px;
        padding-left: 12px;
    }
</style>
