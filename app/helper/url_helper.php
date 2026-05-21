<?php

function base_url($path = '')
{
    return 'http://localhost/minimvc/' . ltrim($path, '/');
}