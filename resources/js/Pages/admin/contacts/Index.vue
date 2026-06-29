<script setup>
import { onMounted } from "vue";
// import AdminLayout from "@/Layouts/AdminLayout.vue";

onMounted(() => {
    $("#contactsTable").DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: route("admin.contacts.data"),

        columns: [
            {
                data: "DT_RowIndex",
                name: "DT_RowIndex",
                orderable: false,
                searchable: false,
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
                data: "subject",
                name: "subject",
            },
            {
                data: "message",
                name: "message",
                render: function (data) {
                    if (!data) return "-";
                    return data.length > 60
                        ? data.substring(0, 60) + "..."
                        : data;
                },
            },
            {
                data: "created_at",
                name: "created_at",
            },
            {
                data: "action",
                name: "action",
                orderable: false,
                searchable: false,
            },
        ],

        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
    });
});
</script>

<template>
    <AdminLayout>
        <div class="min-h-screen bg-gray-100 p-6">

            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        Contact Messages
                    </h1>

                    <p class="text-gray-500 mt-1">
                        Manage all customer contact requests.
                    </p>
                </div>
            </div>

            <!-- Card -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-200">

                <div class="border-b px-6 py-4">
                    <h2 class="font-semibold text-lg text-gray-700">
                        Contact List
                    </h2>
                </div>

                <div class="p-6 overflow-x-auto">

                    <table
                        id="contactsTable"
                        class="display stripe hover w-full"
                    >
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th width="150">Action</th>
                            </tr>
                        </thead>

                        <tbody></tbody>
                    </table>

                </div>
            </div>

        </div>
    </AdminLayout>
</template>
