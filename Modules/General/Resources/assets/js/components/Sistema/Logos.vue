<template>
    <v-card outlined>
        <v-card-subtitle class="py-2 d-flex">
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <!-- LogoApp -->
                <!-- <v-col cols="12" sm="4">
                    <InputImage
                        label="App"
                        v-model="form.App"
                    />
                </v-col> -->
                <!-- LogoHos -->
                <v-col cols="12" sm="4">
                    <InputImage
                        label="Hospital"
                        v-model="form.Hospital"
                        class="mx-auto"
                    />
                </v-col>
                <!-- LogoReg -->
                <v-col cols="12" sm="4">
                    <InputImage
                        label="Region"
                        v-model="form.Region"
                        class="mx-auto"
                    />
                </v-col>
                <v-col cols="12" sm="4">
                    <InputImageCab
                        label="Cabecera"
                        v-model="form.Cabecera"
                        class="mx-auto"
                    />
                </v-col>
            </v-row>
        </v-card-text>
        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn small text color="blue" @click="onSave()" :loading="saving">Guardar</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import InputImage from './InputImage.vue'
import InputImageCab from './InputImageCab.vue'
export default {
    components: {
        InputImage,
        InputImageCab,
    },

    props: {
        dataForm: {
            type: Object,
            default: () => ({})
        },
        readonly: {
            type: Boolean,
            default: false
        }
    },

    data() {
        return {
            title: 'LOGOS',
            saving: false,
            form: new Form({
                App: null,
                Hospital: null,
                Region: null,
                Cabecera: null,
            })
        }
    },

    watch: {
        dataForm: {
            deep: true,
            immediate: true,
            handler: function (val) {
                if(Object.keys(val).length > 0){
                    this.form.fill(val)
                }
            },
        }
    },

    methods: {
        async onSave() {
            try {
                this.saving = true
                const {data} = await this.form.put('/common/sistema/logos')
                this.$emit('update', data.data)
                this.$toast('success', 'Imagenes guardadas!')
                setTimeout(() => {
                    window.location.reload();
                }, 500); // Dar un breve retraso para que el usuario vea el mensaje
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al guardar los datos')
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style>

</style>
