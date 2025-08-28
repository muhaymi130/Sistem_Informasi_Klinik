<?php

namespace Config;

class Setting
{
    static $setting;

    private const TMP = "tmp";

    public function tmp()
    {
        return self::TMP . "/superial";
    }

    public function charset()
    {
        return "utf-8";
    }

    public function judul()
    {
        return "Yayasan Aulia Rahma";
    }

    public function avatar()
    {
        return base_url("image/avatar/avatar11.png");
    }

    public function author()
    {
        return "Yayasan Aulia Rahma";
    }

    public function description()
    {
        return "Yayasan Aulia Rahma";
    }

    public function keywords()
    {
        return "Yayasan Aulia Rahma";
    }

    public function tmp_views()
    {
        return $this->tmp() . "/index.php";
    }

    public function siapa()
    {
        return "Yayasan Aulia Rahma";
    }

    static function instance()
    {
        if (self::$setting) {
            return self::$setting;
        }
        self::$setting = new self();
        return self::$setting;
    }
}