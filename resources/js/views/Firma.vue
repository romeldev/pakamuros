<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="500"
    >
        <v-card>
            <v-card-title>
                <v-icon v-if="icon" left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn @click="closeForm()" icon>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <div class="imagen-animada w-60px h-60px mb-10 mt-4">
                        <img src="https://mad3.hospitaljaen.gob.pe/static/images/icono_firmagrc.png" class="w-100" alt="">
                    </div>
                </div>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: null,
            title: 'Firma',
            dialog: false,
            img: 'https://mad3.hospitaljaen.gob.pe/static/images/icono_firmagrc.png',
        }
    },

    methods: {
        open() {
            this.dialog = true
        },
    }
}
</script>

<style>

</style>
