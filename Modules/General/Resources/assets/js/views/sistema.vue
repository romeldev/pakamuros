<template>
    <v-row class="pa-3">
        <v-col cols="12" sm="6">
            <General :data-form="form.General" @update="updateGeneral"/>
        </v-col>
        <v-col cols="12" sm="6">
            <Reniec :data-form="form.Reniec" @update="updateReniec"/>
        </v-col>
        <v-col cols="12" sm="6">
            <Logos :data-form="form.Logos" @update="updateLogos"/>
        </v-col>
    </v-row>
</template>

<script>
import General from '../components/Sistema/General.vue'
import Reniec from '../components/Sistema/Reniec.vue'
import Logos from '../components/Sistema/Logos.vue'

export default {
    components: {
        General,
        Reniec,
        Logos,
    },

    data() {
        return {
            form: new Form({
                General: {},
                Reniec: {},
                Logos: {},
            })
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        updateGeneral(data) {
            this.form.General = data
        },

        updateReniec(data) {
            this.form.Reniec = data
        },

        updateLogos(data) {
            this.form.Logos = data
        },

        async getData() {
            try {
                this.loading = true
                const {data} = await axios.get('/common/sistema')
                this.form.fill(data.data)
            } catch (error) {
                
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style>

</style>