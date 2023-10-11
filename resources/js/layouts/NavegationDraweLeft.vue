<template>
    <v-navigation-drawer style="height: calc(100%) !important;"
        v-model="drawerLeft"
        :mini-variant="miniVariant"
        :clipped="clipped"
        fixed
        app
    >
        <v-list>
            <v-list-group
                v-for="(grupo, i) in grupos"
                :key="i"
                :value="false"
                :no-action="noAction"
                v-if="grupo.items.length > 0 && barGroup(grupo.clave)"
            >
                <template  #prependIcon>
                    <v-icon v-if="$isIcon(grupo.icon)">{{grupo.icon}}</v-icon>
                    <img v-else :src="$imgIcon(grupo.icon)" width="24" height="24" />
                </template>
                <template v-slot:activator>
                    <v-list-item-content>
                        <v-list-item-title>
                            <div class="text-wrap">
                                {{ grupo.title }}
                            </div>
                        </v-list-item-title>
                    </v-list-item-content>
                </template>
                <v-list-item
                    v-for="(item, j) in grupo.items"
                    :key="j"
                    :to="item.to"
                    router
                    exact
                    v-if="barItem(item.clave)"
                    class="ml-3"
                >
                    <v-list-item-action>
                        <v-icon v-if="$isIcon(item.icon)">{{item.icon}}</v-icon>
                        <img v-else :src="$imgIcon(item.icon)" width="24" height="24" />
                        <!-- <v-icon>{{ item.icon }}</v-icon> -->
                    </v-list-item-action>
                    <v-list-item-content>
                        <v-list-item-title>
                            <div class="text-wrap" style="width: 6rem">
                                {{ item.title }}
                            </div>
                        </v-list-item-title>
                    </v-list-item-content>
                </v-list-item>
            </v-list-group>
        </v-list>
    </v-navigation-drawer>
</template>

<script>
import {groupsLeft} from '../config/groups';
export default {
    props: ["drawer", "miniVariant", "clipped", "noAction"],
    data: () => ({
        grupos: [],
    }),
    computed: {
        drawerLeft: {
            get() {
                return this.drawer;
            },
            set(val) {
                this.$emit("update:drawer", val);
            },
        },
    },
    created() {
        this.grupos = groupsLeft.map(grupo => {
            grupo.items = grupo.items.filter(item => this.barItem(item.clave))
            return grupo;
        });
    },

    methods: {
    }
};
</script>

<style scoped>
/* .v-list-item {
    padding: 0px 0px 0px 16px;
}

.v-application--is-ltr .v-list-item__action:first-child,
.v-application--is-ltr .v-list-item__icon:first-child {
    margin-right: 24px;
}

.v-application--is-ltr .v-list-item__icon:last-of-type:not(:only-child) {
    margin-left: 0px;
} */
</style>
