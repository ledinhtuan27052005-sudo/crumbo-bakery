<?php

return [
    /*
    |--------------------------------------------------------------------------
    | 1. Chuẩn hóa 7 Trạng thái Vòng đời Đơn hàng (order_status) — Chuẩn LAB 04
    |--------------------------------------------------------------------------
    */
    'order_statuses' => [
        'pending'       => '1. Chờ xác nhận',
        'confirmed'     => '2. Đã xác nhận',
        'preparing'     => '3. Đang chuẩn bị',
        'ready_to_ship' => '4. Chờ giao hàng',
        'shipping'      => '5. Đang giao',
        'completed'     => '6. Hoàn thành',
        'cancelled'     => '7. Đã hủy',
    ],

    /*
    |--------------------------------------------------------------------------
    | Ma trận Chuyển tiếp Trạng thái Đơn hàng Hợp lệ (State Machine)
    |--------------------------------------------------------------------------
    */
    'allowed_order_transitions' => [
        'pending'       => ['confirmed', 'cancelled'],
        'confirmed'     => ['preparing', 'cancelled'],
        'preparing'     => ['ready_to_ship', 'cancelled'],
        'ready_to_ship' => ['shipping', 'cancelled'],
        'shipping'      => ['completed', 'cancelled'],
        'completed'     => [], // Đã hoàn thành -> Khóa chỉnh sửa
        'cancelled'     => [], // Đã hủy -> Khóa chỉnh sửa
    ],

    /*
    |--------------------------------------------------------------------------
    | 2. Chuẩn hóa 4 Trạng thái Thanh toán Độc lập (payment_status)
    |--------------------------------------------------------------------------
    */
    'payment_statuses' => [
        'unpaid'         => 'Chưa thanh toán',
        'paid'           => 'Đã thanh toán',
        'refund_pending' => 'Chờ hoàn tiền',
        'refunded'       => 'Đã hoàn tiền',
    ],

    /*
    |--------------------------------------------------------------------------
    | 3. Phương thức Thanh toán Hỗ trợ (payment_method)
    |--------------------------------------------------------------------------
    */
    'payment_methods' => [
        'cod'   => 'Thanh toán khi nhận hàng (COD)',
        'vnpay' => 'Thanh toán trực tuyến VNPay Sandbox',
        'momo'  => 'Ví điện tử MoMo Sandbox',
    ],

    /*
    |--------------------------------------------------------------------------
    | 4. Chuẩn hóa 3 Tình trạng Món ăn (food_status)
    |--------------------------------------------------------------------------
    */
    'food_statuses' => [
        'available'    => 'Còn hàng',
        'out_of_stock' => 'Tạm hết hàng',
        'discontinued' => 'Ngừng bán',
    ],

    /*
    |--------------------------------------------------------------------------
    | 5. Phân quyền Tài khoản Hệ thống (role & status)
    |--------------------------------------------------------------------------
    */
    'user_roles' => [
        'customer' => 'Khách hàng',
        'staff'    => 'Nhân viên cửa hàng',
        'admin'    => 'Quản trị viên',
    ],

    'user_statuses' => [
        'active' => 'Đang hoạt động',
        'locked' => 'Đã bị khóa',
    ],
];

