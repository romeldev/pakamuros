<template>
    <div :style="`overflow-x: auto; white-space: nowrap; height: ${height}px;`">
        <v-list class="py-0 ">
            <v-list-item-group v-model="_internalModel" color="#6FAD45">
                <v-list-item
                    v-for="(item, key) in items"
                    :key="key"
                    :value="item.idBundle"
                >
                    <v-list-item-content>
                        <v-list-item-title>
                            {{
                                item.fechaTermino
                                    ? $moment(item.fechaTermino).format(
                                          "DD/MM/YYYY hh:mm A"
                                      )
                                    : null
                            }}
                        </v-list-item-title>
                        <v-list-item-subtitle>
                            {{ item.servicio }}
                        </v-list-item-subtitle>
                        <v-list-item-subtitle class="text-caption">
                            {{ item.establecimiento }}
                        </v-list-item-subtitle>
                    </v-list-item-content>
                </v-list-item>

            </v-list-item-group>

            <div style="height: 4px">
                <v-progress-linear
                    indeterminate
                    color="renhice"
                    v-if="loading"
                ></v-progress-linear>
            </div>

            <v-btn
                v-if="hasMore"
                block
                text
                tile
                :loading="loading"
                @click="onMore"
                color="renhice"
                dark
            >Cargar mas</v-btn>
        </v-list>
    </div>
</template>

<script>
export default {

    props: {
        items: {
            type: Array,
            default: () => [],
        },
        hasMore: {
            type: Boolean,
            default: false,
        },
        loading: {
            type: Boolean,
            default: false,
        },
        height: {
            type: Number,
        },

        // v-model
        model: {
            type: Object,
        }
    },


    computed: {
        _internalModel: {
            get() {
                return this.model;
            },
            set(value) {
                this.$emit("input", value);
            }
        }
    },

    methods: {
        onMore() {
            this.$emit("click:more");
        },
    }

};
</script>

<style>
</style>
