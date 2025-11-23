<?php

namespace app\models\enums;

enum UserActivityType: string
{
    case BANNER_CLICK = 'banner_click';
    case PROMO_VIEW = 'promo_view';
    case MESSAGE_READ = 'message_read';
}