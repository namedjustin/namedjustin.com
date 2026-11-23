<?php

namespace NamedJustin\Enums;

enum LoginResult
{
    case Success;
    case IncorrectPassword;
    case Locked;
}
