<?php
// src/Contracts/DapatDiarsipkan.php

interface DapatDiarsipkan
{
    public function arsipkan(): bool;
    public function isDiarsipkan(): bool;
}