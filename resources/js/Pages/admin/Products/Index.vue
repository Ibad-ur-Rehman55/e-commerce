
<template>
    <div class="container-fluid py-4">

        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Products</h4>

                <a href="/products/create" class="btn btn-primary">
                    Add Product
                </a>
            </div>

            <div class="card-body">

                <table
                    id="productsTable"
                    class="table table-bordered table-hover w-100">

                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th width="150">Action</th>
                    </tr>
                    </thead>

                </table>

            </div>
        </div>

    </div>
</template>

<script setup>
import { onMounted } from "vue";

onMounted(() => {
    $("#productsTable").DataTable({
        processing: true,
        serverSide: true,
        ajax: route('products.data'),

        columns: [
            { data: "DT_RowIndex", searchable: false, orderable: false },
            { data: "image" },
            { data: "name" },
            { data: "category" },
            { data: "price" },
            { data: "stock" },
            { data: "status" },
            { data: "action", searchable: false, orderable: false },
        ],
    });
});
</script>

<style>
table.dataTable tbody td{
    vertical-align: middle;
}

.dataTables_filter{
    margin-bottom:15px;
}

.dataTables_length{
    margin-bottom:15px;
}

.card{
    border-radius:12px;
}

.table img{
    border-radius:8px;
    object-fit:cover;
}
</style>
