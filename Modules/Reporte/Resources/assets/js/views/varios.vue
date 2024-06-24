<template>
    <v-row class="pa-3">
        <v-col cols="12" sm="6" md="4" lg="3" v-for="(item, key) in items" :key="key">
            <v-card outlined @click="onReport(item)">
                <v-img :src="item.image" height="160" v-if="item.image"></v-img>
                <v-card height="160" class="d-flex justify-center align-center" v-else>
                    <v-icon size="64">mdi-chart-box</v-icon>
                </v-card>
                <v-card-actions class="d-flex text-center">
                    <span class="font-size-bold">{{ item.title }}</span>
                </v-card-actions>
            </v-card>
        </v-col>
    </v-row>
</template>

<script>
export default {
    data() {
        return {
            title: 'Reporte de Varios',

            items: [
                {
                    title: 'CATALOGO DE PRECIOS',
                    image: '/build/img/sismed.png',
                    action: 'openFormCatPre'
                },
                {
                    title: 'EGRESOS DE EMERGENCIA',
                    image: null,
                    action: '/reportes/egresos-emer'
                },
            ],
        }
    },

    methods: {
        onReport(item){
            // verificar si item.action contiene al menos un caracter "/"
            if(item.action.indexOf('/') !== -1){
                console.log('abrir en nueva pagina')
            }else{
                this[item.action]()
            }
        },

        openFormCatPre() {
            console.log('openFormCatPre')
        },
    }
}
</script>

<style>

</style>