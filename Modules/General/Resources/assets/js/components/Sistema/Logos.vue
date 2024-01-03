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
                <v-col cols="12" sm="4">

                    <v-card width="160" height="160" outlined style="position: relative;">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSsu_wZ6zaD_-I9yTU4t1X3s76skuUnc469YQ&usqp=CAU" width="100%">

                        <v-btn block text class="primary" style="position: absolute; bottom: 0; left: 0;">
                            <v-icon left>mdi-camera</v-icon>
                            Subir
                        </v-btn>
                    </v-card>
                    <!-- <v-text-field dense outlined
                        label="LogoApp"
                        v-model="form.LogoApp"
                        hide-details="auto"
                        :error="form.errors.has('LogoApp')"
                        :error-messages="form.errors.get('LogoApp')"
                        :readonly="readonly"
                    ></v-text-field> -->
                </v-col>
                <!-- LogoHos -->
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        label="LogoHos"
                        v-model="form.LogoHos"
                        hide-details="auto"
                        :error="form.errors.has('LogoHos')"
                        :error-messages="form.errors.get('LogoHos')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- LogoReg -->
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        label="LogoReg"
                        v-model="form.LogoReg"
                        hide-details="auto"
                        :error="form.errors.has('LogoReg')"
                        :error-messages="form.errors.get('LogoReg')"
                        :readonly="readonly"
                    ></v-text-field>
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
export default {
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
                LogoApp: null,
                LogoHos: null,
                LogoReg: null,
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