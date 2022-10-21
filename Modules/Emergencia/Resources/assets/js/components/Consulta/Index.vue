<template>

    <v-row>
        <v-col cols="12" md="4" lg="3">
            <v-row>
                <v-col cols="12">
                    <InfoEstancias
                        ref="InfoEstancias"
                        :id-atencion="IdAtencion"
                    />
                </v-col>
                <v-col cols="12">
                    <InfoPaciente
                        ref="InfoPaciente"
                        :id-atencion="IdAtencion"
                    />
                </v-col>
                <v-col cols="12">
                    <InfoAdmision
                        ref="InfoAdmision"
                        :id-atencion="IdAtencion"
                    />
                </v-col>
            </v-row>
        </v-col>
        <v-col cols="12" md="8" lg="9">
            <v-tabs
                v-model="tab"
                centered
                slider-color="yellow"
            >
                <v-tab key="tab-diagnosticos">
                    DIAGNOSTICOS
                </v-tab>
                <v-tab key="tab-recetas">
                    RECETAS
                </v-tab>
                <v-tab key="tab-anamnesis">
                    ANAMNESIS
                </v-tab>
            </v-tabs>
            
            <v-tabs-items v-model="tab">
                <v-tab-item key="tab-diagnosticos" eager>
                    <Diagnosticos ref="Diagnosticos" />
                </v-tab-item>
                <v-tab-item key="tab-recetas" eager>
                    <Recetas ref="Recetas" />
                </v-tab-item>
                <v-tab-item key="tab-anamnesis" eager>
                    <Anamnesis ref="Anamnesis" />
                </v-tab-item>
            </v-tabs-items>
        </v-col>
    </v-row>
</template>

<script>
import InfoEstancias from './InfoEstancias.vue'
import InfoPaciente from './InfoPaciente.vue'
import InfoAdmision from './InfoAdmision.vue'
import Diagnosticos from './../Diagnostico/Index.vue'
import Recetas from './../Receta/Index.vue'
import Anamnesis from './../Anamnesis/Index.vue'

export default {
    props: [ 'IdPaciente', 'IdAtencion' ],

    components: {
        InfoEstancias,
        InfoPaciente,
        InfoAdmision,
        Diagnosticos,
        Recetas,
        Anamnesis,
    },

    data() {
        return {
            tab: 2,
            // IdAtencion: '328586',
            // IdPaciente: '77185',
        }
    },

    mounted() {
        console.log('idAtencion', this.IdAtencion)
        console.log('idPaciente', this.IdPaciente)
    },

    methods: {
        getData() {
            this.$refs.InfoEstancias.getData(this.IdAtencion)
            this.$refs.InfoPaciente.getData(this.IdPaciente)
            this.$refs.InfoAdmision.getData(this.IdAtencion)
            this.$refs.Diagnosticos.getData(this.IdAtencion)
            // this.$refs.Recetas.getData(this.IdAtencion)
            this.$refs.Anamnesis.getData(this.IdAtencion)
        }
    }
}
</script>

<style>

</style>