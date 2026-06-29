<script setup>
import { Head } from "@inertiajs/vue3";
import { onMounted } from "vue";

onMounted(() => {
    $("#ordersTable").DataTable({
        processing: true,
        serverSide: true,
        destroy: true,
        ajax: route("orders.data"),

        columns: [
            {
                data: "DT_RowIndex",
                name: "DT_RowIndex",
                searchable: false,
                orderable: false,
            },
            {
                data: "id",
                name: "id",
            },
            {
                data: "customer_name",
                name: "customer_name",
            },
            {
                data: "email",
                name: "email",
            },
           
            {
                data: "total_amount",
                name: "total_amount",
            },
            {
                data: "status",
                name: "status",
            },
            {
                data: "action",
                name: "action",
                searchable: false,
                orderable: false,
            },
        ],
    });
});
</script>

<template>
    <Head title="Orders" />

    <div class="container-fluid">
        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Orders</h4>
            </div>

            <div class="card-body">
                <table
                    id="ordersTable"
                    class="table table-bordered table-striped w-100"
                >
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>
                </table>
            </div>

        </div>
    </div>
</template>
