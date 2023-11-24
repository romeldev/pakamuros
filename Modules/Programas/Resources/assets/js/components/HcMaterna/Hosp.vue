<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>{{  title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-text-field dense outlined
                        type="date"
                        v-model="form[formProp].Fecha"
                        label="Fecha"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.Fecha`)"
                        :error-messages="form.errors.get(`${formProp}.Fecha`)"
                    ></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-text-field dense outlined
                        v-model="form[formProp].DxCodigo"
                        label="CIE-10"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.DxCodigo`)"
                        :error-messages="form.errors.get(`${formProp}.DxCodigo`)"

                        append-outer-icon="mdi-magnify"
                        placeholder="Código"
                        @click:append-outer="$refs.SearchDx.open()"
                        @keyup.enter="searchDxByCodigo"
                        :loading="searchingDx"
                    ></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-text-field dense outlined
                        v-model="form[formProp].DxDescripcion"
                        label="Diagnóstico"
                        hide-details="auto"
                        :error="form.errors.has(`${formProp}.DxDescripcion`)"
                        :error-messages="form.errors.get(`${formProp}.DxDescripcion`)"
                        readonly
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-card-text>

        <SearchDx ref="SearchDx" @select="handleSelectDx"/>
    </v-card>
</template>

<script>
export default {
    props: {
        form: {
            type: Object,
            required: true
        },
        formProp: {
            type: String,
            required: true
        }
    },

    data() {
        return {
            title: 'Hospitalización',
            searchingDx: false,
        }
    },

    methods: {
        handleSelectDx(data) {
            this.form[this.formProp].DxCodigo = data.Codigo
            this.form[this.formProp].DxDescripcion = data.Descripcion
        },

        async searchDxByCodigo(value) {
            this.searchingDx = true
            this.form[this.formProp].DxDescripcion = null
            const codigo = value.target.value
            this.$refs.SearchDx.form.Codigo = codigo
            await this.$refs.SearchDx.getData()
            const items = this.$refs.SearchDx.items
            this.searchingDx = false

            if(items.length === 0) {
                this.$toast('error', `No se encontró el diagnóstico con código ${codigo}`)
            } else if(items.length === 1) {
                this.handleSelectDx(this.$refs.SearchDx.items[0])
                this.$refs.SearchDx.close()
            }
        },
    }
}
</script>

<style>

</style>