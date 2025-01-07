<template>
    <v-card outlined class="ma-3">
        <v-card-title>
            <v-icon>mdi-flask-plus</v-icon>
            <span class="title">
                HL7 TEST
            </span>
        </v-card-title>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <AtencionField ref="atencionFieldRef" clearable disabledSearched v-model="form.IdCuenta"
                        @handleItem="handleAtencion" :disableSelectFunction="(x) => x.IdEstadoCuenta != 1"
                        :loading="form.busy" :errorMessages="form.errors.get('IdCuenta')"
                        @keydown:enter="searchCuenta()" @click:clear="clearCuenta()">
                    </AtencionField>
                </v-col>
                <v-col cols="6">
                    <v-text-field label="Name" outlined></v-text-field>
                </v-col>
                <v-col cols="6">
                    {{ form.json  }}
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    data: () => ({
        form: new Form({
            IdCuenta: null,
            busy: false,
            json: null,
        }),
    }),
    methods:{
        clearCuenta() {
            this.form.json = null;
        },
        async searchCuenta() {
            if (this.isNull(this.form.IdCuenta) || this.$refs.atencionFieldRef.searched) return;
            this.clearCuenta();
            await this.$refs.atencionFieldRef.search()
        },
        async handleAtencion(item) {
            this.form.json = item;
            console.log(item);
        }
    }
}
</script>

<style></style>
