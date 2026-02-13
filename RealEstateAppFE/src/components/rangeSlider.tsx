import Box from "@mui/material/Box";
import Slider from "@mui/material/Slider";
import { Control, Controller, FieldPath, FieldValues } from "react-hook-form";

type RangeSliderProps<T extends FieldValues> = {
  name: FieldPath<T>;
  control: Control<T>;
  step: number;
  min: number;
  max: number;
  minDistance:number;
};

export default function RangeSlider<T extends FieldValues>({name, control, step, min, max, minDistance}: RangeSliderProps<T>) {

  
  return (
    <Box sx={{ width: 300 }}>
      <Controller
        name={name}
        control={control}
        render={({ field }) => {
          
          const { value, onChange } = field;

          const handleChange = ( // from Material UI, prevents thumb crossing
            event: Event,
            newValue: number | number[],
            activeThumb: number
          ) => {
            if (!Array.isArray(newValue)) return;

            let updatedValue: number[];
            if (activeThumb === 0) {
              updatedValue = [Math.min(newValue[0], value[1] - minDistance), value[1]];
            } else {
              updatedValue = [value[0], Math.max(newValue[1], value[0] + minDistance)];
            }
            onChange(updatedValue);
          };

          return (
            <>
              <h4 id="price">
                ${value?.[0] || min} - ${value?.[1] || max}pw
              </h4>
              <Slider
                {...field} 
                value={value} // Uses the value from useForm
                onChange={handleChange}
                valueLabelDisplay="auto"
                disableSwap
                step={step}
                min={min}
                max={max}
              />
            </>
          );
        }}
      />
    </Box>
  );
}