import React from "react";
import InputError from "../input-error";
import { Input } from "../ui/input";
import { Label } from "../ui/label";
import FormLabel from "./form-label";
import { cn } from "@/lib/utils";

type Props = {
    hasError?: string
    id?: string;
    name?: string;
    type?: string;
    label?: string;
    value?: string;
    className?: string;
    layout?: string;
    labelRequired?: boolean;
    placeholder?: string;
    disabled?: boolean;
    defaultValue?: string;
    onChange?: React.ChangeEventHandler<HTMLInputElement>;

}
export default function FormInput({ id, name, type = "text", layout = "col", label, className,onChange,
     placeholder, labelRequired = false, hasError, value, disabled = false, ...props }: Props) {
    return (
        <div className="flex flex-col gap-1.5  w-full">
            {label &&
                <FormLabel
                    id={id}
                    label={label}
                    labelRequired={labelRequired}
                />
            }
            <input
                id={id}
                name={name}
                type={type}
                value={value}
                onChange={onChange}
                className={cn('block border-0 p-3 w-full', 
                     'bg-surface-container ',
                    'focus:ring-2 focus:ring-primary/20 placeholder:text-outline/60 transition-all', className,
                    {
                        'ring-1 ring-destructive': hasError,

                        'bg-zinc-100': disabled
                    })
                }

                placeholder={placeholder}
                // {...(disabled && { "disabled": true })}
                {...props}
            />

            <InputError message={hasError} />

        </div>

    );
}



