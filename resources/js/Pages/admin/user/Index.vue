<script setup>
import { Head } from "@inertiajs/vue3";
import { onMounted } from "vue";

onMounted(() => {
    $("#usersTable").DataTable({
        processing: true,
        serverSide: true,
        destroy: true,
        ajax: route("admin.user.data"),

        columns: [
            {
                data: "DT_RowIndex",
                name: "DT_RowIndex",
                searchable: false,
                orderable: false,
            },
            {
                data: "name",
                name: "name",
            },
            {
                data: "email",
                name: "email",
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
    <Head title="Users" />

    <div class="container-fluid">

        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Users</h4>

                <a href="/admin/users/create" class="btn btn-primary">
                    Add User
                </a>
            </div>

            <div class="card-body">

                <table
                    id="usersTable"
                    class="table table-bordered table-striped w-100"
                >
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>
                </table>

            </div>

        </div>

    </div>
</template>
