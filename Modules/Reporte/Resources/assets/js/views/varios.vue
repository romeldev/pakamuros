<template>
    <div>
        <v-row class="pa-3">
            <v-col cols="12" sm="6" md="4" lg="3" v-for="(item, key) in items" :key="key">
                <v-card outlined @click="onReport(item)">
                    <v-img :src="item.image" height="160" v-if="item.image"></v-img>
                    <v-card flat height="160" class="d-flex justify-center align-center" v-else>
                        <v-icon size="64">mdi-chart-box</v-icon>
                    </v-card>
                    <v-card-actions class="d-flex text-center justify-center">
                        <span class="font-size-bold">{{ item.title }}</span>
                    </v-card-actions>
                </v-card>
            </v-col>
        </v-row>

        <CatPre ref="CatPre" />
    </div>
</template>

<script>
import CatPre from './../components/CatPre.vue'

export default {
    components: {
        CatPre
    },
    data() {
        return {
            title: 'Reporte de Varios',

            items: [
                {
                    title: 'CATÁLOGO DE PRECIOS',
                    image: '/build/img/sismed.png',
                    action: 'openFormCatPre'
                },
                // {
                //     title: 'EGRESOS DE EMERGENCIA',
                //     image: null,
                //     action: '/reportes/egresos-emer'
                // },
            ],
        }
    },

    methods: {
        onReport(item){
            if(item.action.indexOf('/') !== -1){
                console.log('abrir nuevo path', item.action)
            }else{
                this[item.action]()
            }
        },

        openFormCatPre() {
            this.$refs.CatPre.open()
        },
    }
}
</script>

<style>

</style>
