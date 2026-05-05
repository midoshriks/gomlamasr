<style>
    .dropdown-wrapper {
        position: relative;
        /* parent to position dropdown relative to button */
        display: inline-block;
        width: 100%;
        z-index: 999999999999999;
    }

    #dropdown {
        position: absolute;
        top: 100%;
        /* directly below button */
        right: 0;
        /* for RTL, align right */
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 6px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        z-index: 9999;
        z-index: 999999999999999;
        width: 100%;
    }

    /* Main Button */
    #mainBtn {
        background: #007bff;
        color: white;
        padding: 12px 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 15px;
        transition: background 0.2s ease;
        text-align: right;
        width: 100%;
    }

    #mainBtn:hover {
        background: #0056b3;
    }

    /* Dropdown */
    #dropdown {
        margin-top: 8px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        border: 1px solid #e0e0e0;
        overflow: hidden;
        width: 100%;
    }

    .hidden {
        display: none;
    }

    /* Slider container */
    .slider {
        display: flex;
        transition: transform 0.3s ease;
        width: 100;
        /* 3 levels × 300px each */
    }

    /* Levels */
    .level {
        width: 100%;
        flex-shrink: 0;
    }

    .level ul {
        list-style: none;
    }

    .level ul li {
        padding: 12px 16px;
        border-bottom: 1px solid #f0f0f0;
        cursor: pointer;
        font-size: 14px;
        transition: background 0.15s ease;
    }

    .level ul li:hover {
        background: #f5faff;
    }

    /* Back button */


    .backBtnStyle {
        padding: 12px 16px;
        background: #f7f7f7;
        font-size: 14px;
        border: 1px solid #e0e0e0;
        color: #007bff;
        cursor: pointer;
        text-align: right;
        display: block;
        width: 100%;
    }

    .backBtnStyle:hover {
        background: #eef5ff;
    }


    .slider .level {
        width: 100%;
        flex-shrink: 0;
        overflow-y: auto;
        max-height: 360px;
        /* adjust height to fit your design */
        direction: rtl;
        /* keep RTL alignment */
        scrollbar-width: thin;
        /* Firefox */
        scrollbar-color: #ccc transparent;
    }

    .slider .level::-webkit-scrollbar {
        width: 6px;
    }

    .slider .level::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 4px;
    }
</style>