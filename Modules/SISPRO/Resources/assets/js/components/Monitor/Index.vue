<template>
    <div>
        <v-card class="d-flex align-center" tile flat>
            <v-icon class="ml-3">mdi-filter-multiple</v-icon>
            <v-row class="ma-0">
                <v-col cols="12" sm="6">
                    <v-text-field
                        dense
                        type="date"
                        v-model="form.desde"
                        placeholder="Desde"
                        hide-details="auto"
                        filled
                        rounded
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-text-field
                        dense
                        type="date"
                        v-model="form.hasta"
                        placeholder="Hasta"
                        hide-details="auto"
                        filled
                        rounded
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
            </v-row>

            <v-btn
                @click="getData()"
                :loading="loading"
                class="primary mr-3"
                fab
                small
            >
                <v-icon>mdi-magnify</v-icon>
            </v-btn>
        </v-card>
        <v-divider class="my-0"></v-divider>
        <v-row class="ma-0">
            <v-col cols="12" md="6">
                <FuasEnviados ref="FuasEnviados" :loading="loading" />
            </v-col>
            <v-col cols="12" md="6"> </v-col>
        </v-row>
    </div>
</template>

<script>
import FuasEnviados from "./FuasEnviados.vue";
export default {
    components: {
        FuasEnviados,
    },
    data() {
        return {
            form: new Form({
                desde: this.$moment().startOf("week").format("YYYY-MM-DD"),
                hasta: this.$moment().format("YYYY-MM-DD"),
            }),

            loading: false,

            stats: {},
        };
    },

    mounted() {
        this.getData();
    },

    methods: {
        async getData() {
            try {
                this.loading = true;
                const params = {
                    desde: this.form.desde,
                    hasta: this.form.hasta,
                };
                const { data } = await axios.get(
                    "/sis/v2/monitor/fuas-enviados",
                    { params }
                );

                let dataset = [];
                let labels = [];

                Object.keys(data).forEach((key) => {
                    const item = data[key];
                    labels.push(key);
                    dataset.push(item.atenciones);
                });

                this.$refs.FuasEnviados.setData(labels, dataset);
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loading = false;
            }
        },
    },
};
</script>

<style>
</style>
