<template>
    <fieldset class="border-none">
        <legend class="full-width">
            <v-row dense no-gutters justify="space-between">
                <v-col cols="auto">
                    <v-chip small label outlined>
                        <VueIcon :icon="iconTag" :color="iconColor" />
                        {{ textTag }}
                    </v-chip>

                    <!-- <template v-if="filter">
                        <v-btn class="font-weight-bold font-custom control-label"
                            :color="seeMoreCmp ? 'error' : 'primary'" small text @click="clickSeeMore">
                            <strong> {{ seeMoreCmp ? "- Filtros" : "+ Filtros" }}
                            </strong>
                        </v-btn>
                    </template> -->
                    <template>
                        <!-- <v-btn color="primary" @click="$emit('click:search')" fab x-small title="BUSCAR"
                            :loading="loading">
                            <v-icon>mdi-magnify</v-icon>
                        </v-btn> -->
                        <v-btn v-if="clearable" color="error" @click="clickClean()" fab x-small title="LIMPIAR FILTROS"
                            :loading="loading" outlined>
                            <v-icon>mdi-broom</v-icon>
                        </v-btn>
                    </template>

                </v-col>

                <slot name="footer.append">
                </slot>


                <template v-if="crud">
                    <slot name="crud">
                        <v-col cols="auto">
                            <!-- <v-spacer></v-spacer> -->
                            <template v-if="$vuetify.breakpoint.xsOnly">
                                <v-btn color="primary" dark fab style="width: 24px; height: 24px;"
                                    @click="$emit('click:create')">
                                    <v-icon small>mdi-plus</v-icon>
                                </v-btn>
                            </template>
                            <template v-else>
                                <!-- <v-btn color="primary" small @click="$emit('click:create')">
                                    <v-icon left>mdi-plus</v-icon>
                                    Nuevo
                                </v-btn> -->
                                <v-btn color="primary" small @click="emitCrudEvent">
                                    <v-icon left>mdi-plus</v-icon>
                                    Nuevo
                                </v-btn>

                            </template>
                        </v-col>
                    </slot>
                </template>

            </v-row>
        </legend>

        <template v-if="seeMoreCmp">
            <v-row dense>
                <!-- <slot name="body.prepend">
                </slot> -->
                <!-- <slot name="date-filter">
                    <v-col cols="12" sm="3">
                        <v-text-field label="Buscar" outlined dense hide-details="auto"></v-text-field>
                    </v-col>
                </slot> -->

                <slot name="body.append">
                </slot>
                <template>
                    <v-col cols="2" sm="2" md="1">

                        <v-btn color="primary" @click="$emit('click:search')" fab small title="BUSCAR"
                            :loading="loading">
                            <v-icon>mdi-magnify</v-icon>
                        </v-btn>
                    </v-col>
                </template>
            </v-row>

        </template>


        <!-- <slot name="footer.append">
        </slot> -->

    </fieldset>
</template>

<script>
export default {
    props: {
        clearable: { type: Boolean, default: false, },
        crud: { type: Boolean, default: false, },
        filter: { type: Boolean, default: false, },
        iconColor: { type: String, default: null },
        iconTag: { type: String, required: true, },
        textTag: { type: String, required: true, },
        value: { type: Boolean, default: null },
        loading: { type: Boolean, default: false },
    },
    data: () => ({
        seeMore: true,
    }),
    computed: {
        seeMoreCmp: {
            get() {
                // return this.isNotNull(this.value) ? this.value : this.seeMore;
                return true;
            },
            set(value) {
                this.seeMore = value;
                this.$emit('input', value);
            }
        }
    },
    methods: {
        clickSeeMore() {
            this.seeMoreCmp = !this.seeMoreCmp;
        },
        clickClean() {
            this.$router.replace({
                name: this.$route.name,
                query: {},
            })
            this.$emit('click:clean');
        },
        emitCrudEvent() {
            console.log('Emitido desde CDataFilter'); // Verificación en consola
            this.$emit('click:crud', { action: 'create', item: {} });
        }
    },
}
</script>
