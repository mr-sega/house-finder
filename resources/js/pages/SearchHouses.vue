<template>
    <div>
        <h2>Search Houses</h2>

        <el-form :inline="true" @submit.prevent="searchHouses">
            <el-form-item>
                <el-input v-model="filters.name" placeholder="Name"></el-input>
            </el-form-item>
            <el-form-item>
                <el-input-number v-model="filters.bedrooms" placeholder="Bedrooms"></el-input-number>
            </el-form-item>
            <el-form-item>
                <el-input-number v-model="filters.bathrooms" placeholder="Bathrooms"></el-input-number>
            </el-form-item>
            <el-form-item>
                <el-input-number v-model="filters.storeys" placeholder="Storeys"></el-input-number>
            </el-form-item>
            <el-form-item>
                <el-input-number v-model="filters.garages" placeholder="Garages"></el-input-number>
            </el-form-item>
            <el-form-item>
                <el-input-number v-model="filters.price_min" placeholder="Min Price"></el-input-number>
            </el-form-item>
            <el-form-item>
                <el-input-number v-model="filters.price_max" placeholder="Max Price"></el-input-number>
            </el-form-item>
            <el-form-item>
                <el-button type="primary" @click="searchHouses">Search</el-button>
            </el-form-item>
        </el-form>

        <el-loading v-if="loading" tip="Loading..."></el-loading>

        <el-table v-if="houses.length" :data="houses" style="width: 100%">
            <el-table-column prop="name" label="Name"></el-table-column>
            <el-table-column prop="price" label="Price"></el-table-column>
            <el-table-column prop="bedrooms" label="Bedrooms"></el-table-column>
            <el-table-column prop="bathrooms" label="Bathrooms"></el-table-column>
            <el-table-column prop="storeys" label="Storeys"></el-table-column>
            <el-table-column prop="garages" label="Garages"></el-table-column>
        </el-table>

        <div v-else-if="!loading">No results found.</div>
    </div>
</template>

<script>
import axios from 'axios';
export default {
    data() {
        return {
            filters: {
                name: '',
                bedrooms: null,
                bathrooms: null,
                storeys: null,
                garages: null,
                price_min: null,
                price_max: null,
            },
            houses: [],
            loading: false,
        };
    },
    methods: {
        async searchHouses() {
            this.loading = true;
            try {
                const response = await axios.get('/houses/search', { params: this.filters });
                this.houses = response.data;
            } catch (e) {
                console.error(e);
            } finally {
                this.loading = false;
            }
        },
    },
};
</script>
